const mysql = require('mysql2/promise');
const axios = require('axios');

async function createDatabaseConnection() {
    try {
        const connection = await mysql.createConnection({
            // Adjust host, user, password, and database according to your MySQL setup
            host: '192.168.100.100',
            // host: '10.100.100.100', // Example host, change to your actual host
            user: 'nooxs',
            password: '9042thas',
             database: 'nooxs_new'
            //  database: 'nooxs'
        });


        return connection;
    } catch (error) {
        console.error('Error connecting to the database:', error);
        throw error; // Rethrow the error for further handling
    }
}

async function get_datetimeNew() {
    const date = new Date();
    const bangkokOffset = 7 * 60; // Bangkok is UTC+7
    const localOffset = -date.getTimezoneOffset(); // Local offset in minutes (negative if ahead of UTC)

    // Calculate the new date and time in Bangkok time
    const bangkokTime = new Date(date.getTime() + (bangkokOffset - localOffset) * 60 * 1000);

    // Format the date and time in YYYY-MM-DD HH:MM:SS
    const year = bangkokTime.getFullYear();
    const month = String(bangkokTime.getMonth() + 1).padStart(2, '0');
    const day = String(bangkokTime.getDate()).padStart(2, '0');
    const hours = String(bangkokTime.getHours()).padStart(2, '0');
    const minutes = String(bangkokTime.getMinutes()).padStart(2, '0');
    const seconds = String(bangkokTime.getSeconds()).padStart(2, '0');

    const updatedAt = `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;

    return updatedAt;
}

async function main() {
    let connection;

    try {
        connection = await createDatabaseConnection();
    
        const [rows] = await connection.execute('SELECT * FROM `linktivity`');
        // const [rows] = await connection.execute(
        //     'SELECT * FROM `linktivity` WHERE `id_api` = ?',
        //     ['LINKTIVITY-DP6QM']
        //   )
        const createdAt = await get_datetimeNew();
        const updatedAt = await get_datetimeNew();
    
        for (let linktivity of rows) {
            const linktivity_id = linktivity['linktivity_id'];
            const id_api = linktivity['id_api'];
   
            let data = JSON.stringify({
                "id_api": id_api
            });
    
            let config = {
                method: 'post',
                maxBodyLength: Infinity,
                url: 'https://api.japanallpass.com/api/productlinktivity/details',
                headers: {
                    'Content-Type': 'application/json'
                },
                data: data
            };
    
            try {
                const response = await axios.request(config);


                // console.log(response.data,"response.data")
                // Check if the response status is 500, and skip to the next iteration if true
                if (response.status === 500) {
                    console.log(`Skipping linktivity with id_api ${id_api} due to server error.`);
                    continue; // This will skip the current iteration and proceed to the next linktivity
                }
                
                const status = response.data.plans.status;
                const plans = response.data.plans.plans;
    
                for (const plan of plans) {
                
                    const [rows2] = await connection.execute('SELECT * FROM `linktivity_plans` where id = ? ', [plan.id]);
                    let linktivity_plans_id;
                    if (rows2.length === 0) {
                        await connection.execute(
                            'INSERT INTO linktivity_plans (linktivity_id, id,title, created_at, updated_at) VALUES (?, ?, ?, ?, ?)',
                            [linktivity_id, plan.id,plan.title, createdAt, updatedAt]
                        );
                        console.log(`Inserted plan for id_api ${id_api}`);
                        const [newPlan] = await connection.execute('SELECT * FROM `linktivity_plans` where id = ? ', [plan.id]);
                        linktivity_plans_id = newPlan[0].linktivity_plans_id;
                    } else {
                        linktivity_plans_id = rows2[0].linktivity_plans_id;
                        await connection.execute(
                            'UPDATE linktivity_plans SET title = ?, updated_at = ? WHERE id = ?',
                            [plan.title, updatedAt, plan.id]
                        );
                        console.log(`Updated plan for id ${plan.id}`);
                    }
    
                    for (const priceItem of plan.price_information_items) {
                        for (const unit_items of priceItem.unit_items) {
      
                            if (rows2.length > 0) { // ตรวจสอบว่ามีค่าหรือไม่
                                const linktivity_id = rows2[0].linktivity_id;
    
                                if (linktivity_id != null && linktivity_plans_id != null) {
                                    const [rows3] = await connection.execute(
                                        'SELECT * FROM `linktivity_price_information_items` WHERE linktivity_id = ? AND linktivity_plans_id = ? AND id = ? AND name = ?',
                                        [linktivity_id, linktivity_plans_id, unit_items.id, unit_items.name]
                                    );
                    
                                    if (rows3.length === 0) {
                                        console.log("Inserting new item: ", unit_items.id, unit_items.name, linktivity_id, linktivity_plans_id);
                                       
                                        await connection.execute(
                                            'INSERT INTO linktivity_price_information_items (linktivity_id, linktivity_plans_id, id, name, original_amount, display_amount, original_net, display_net, can_be_booking_independ,start_times_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                                            [linktivity_id, linktivity_plans_id, unit_items.id, unit_items.name, unit_items.original_amount, unit_items.display_amount, unit_items.original_net, unit_items.display_net, unit_items.can_be_booking_independ,plan.start_times[0].id, createdAt, updatedAt]
                                        );
                                        if (plan.required_fields_upon_booking.length > 0) {
                                            await connection.execute(
                                                'UPDATE linktivity_price_information_items SET required_fields_upon_booking = ? WHERE linktivity_id = ? AND linktivity_plans_id = ? AND id = ? AND name = ?',
                                                [1, linktivity_id, linktivity_plans_id, unit_items.id, unit_items.name]
                                            );
                                        }
                                    } else {
                                        console.log("Updating existing item: ", unit_items.id, unit_items.name, linktivity_id, linktivity_plans_id);
                                        await connection.execute(
                                            'UPDATE linktivity_price_information_items SET original_amount = ?, display_amount = ?, original_net = ?, display_net = ?, can_be_booking_independ = ?,start_times_id = ? , updated_at = ? WHERE linktivity_id = ? AND linktivity_plans_id = ? AND id = ? AND name = ?',
                                            [unit_items.original_amount, unit_items.display_amount, unit_items.original_net, unit_items.display_net, unit_items.can_be_booking_independ,plan.start_times[0].id, updatedAt, linktivity_id, linktivity_plans_id, unit_items.id, unit_items.name]
                                        );
                                        if (plan.required_fields_upon_booking.length > 0) {
                                            await connection.execute(
                                                'UPDATE linktivity_price_information_items SET required_fields_upon_booking = ? WHERE linktivity_id = ? AND linktivity_plans_id = ? AND id = ? AND name = ?',
                                                [1, linktivity_id, linktivity_plans_id, unit_items.id, unit_items.name]
                                            );
                                        }
                          
                                        const [rows4] = await connection.execute(
                                            'SELECT * FROM `products_plans` WHERE linktivity_plans_id = ? AND name = ? ',
                                            [linktivity_plans_id, unit_items.name]
                                        );
                                        if (rows4.length > 0) {
                                            console.log("Updating products_plans existing item: ", unit_items.original_amount, unit_items.name, linktivity_id, linktivity_plans_id);
                                            await connection.execute(
                                                'UPDATE products_plans SET day = ?,original_amount = ?, updated_at = ? WHERE linktivity_plans_id = ? AND name = ?',
                                                [plan.title,unit_items.original_amount, updatedAt, linktivity_plans_id, unit_items.name]
                                            );
                                        }else{
                                            const [rows6] = await connection.execute(
                                                'SELECT * FROM `products` WHERE id_api = ? ',
                                                [id_api]
                                            );
                                        
                                            const [newPlan] = await connection.execute('SELECT * FROM `linktivity_plans` where id = ? ', [plan.id])
                                 
                                            if(rows6.length>0){
                                            
                                                await connection.execute('INSERT INTO products_plans (linktivity_plans_id,original_amount,products_id,name,day, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)',
                                                    [linktivity_plans_id,unit_items.original_amount,rows6[0].products_id,unit_items.name,newPlan[0].title,createdAt, updatedAt]
                                                )
                                                console.log("INSERT products_plans existing item: ", linktivity_plans_id,unit_items.original_amount,rows6[0].products_id,unit_items.name,newPlan[0].title,createdAt, updatedAt);
                                            }
                                            else{
                                                console.log("products not founded on Database")
                                            }
                                            
                                        }
                                    }
                                }
                            } else {
                                console.log("No data found for linktivity_plans with id", plan.id);
                            }
                        }
                    }
                }
    
                const [updateRows, fields] = await connection.execute(
                    'UPDATE linktivity SET status = ?, updated_at = ? WHERE id_api = ?',
                    [status, updatedAt, id_api]
                );
    
                console.log(`Updated status for id_api ${id_api}`);
            } catch (error) {
                console.error(`Error fetching data for id_api ${id_api}:`, error);
                // Skip this iteration and continue with the next one
                continue;
            }
        }
    
    } catch (error) {
        console.error('Error in main function:', error);
    } finally {
        if (connection) {
            await connection.end(); // Close database connection properly
            console.log('Database connection closed.');
        }
    }
}

main();
//  โค้ด Logic เก่าของ 
    // try {
    //     connection = await createDatabaseConnection();

    //     const [rows] = await connection.execute('SELECT * FROM `linktivity`');

    //     const createdAt = await get_datetimeNew();
    //     const updatedAt = await get_datetimeNew();

    //     for (let linktivity of rows) {
    //         const linktivity_id = linktivity['linktivity_id'];
    //         const id_api = linktivity['id_api'];

    //         let data = JSON.stringify({
    //             "id_api": id_api
    //         });

    //         let config = {
    //             method: 'post',
    //             maxBodyLength: Infinity,
    //             url: 'https://api.japanallpass.com/api/productlinktivity/details',
    //             headers: {
    //                 'Content-Type': 'application/json'
    //             },
    //             data: data
    //         };

    //         const response = await axios.request(config);
          
    //                   // Check if the response status is 500, and skip to the next iteration if true
    //         if (response.status === 500) {
    //         console.log(`Skipping linktivity with id_api ${id_api} due to server error.`);
    //         continue; // This will skip the current iteration and proceed to the next linktivity
    //         }
        
    //         const status = response.data.plans.status;
    //         const plans = response.data.plans.plans;

    //         for (const plan of plans) {
    //             const [rows2] = await connection.execute('SELECT * FROM `linktivity_plans` where id = ? ', [plan.id]);
    //             let linktivity_plans_id;
    //             if (rows2.length === 0) {
    //                 await connection.execute(
    //                     'INSERT INTO linktivity_plans (linktivity_id, id, created_at, updated_at) VALUES (?, ?, ?, ?)',
    //                     [linktivity_id, plan.id, createdAt, updatedAt]
    //                 );
    //                 console.log(`Inserted plan for id_api ${id_api}`);
    //                 const [newPlan] = await connection.execute('SELECT * FROM `linktivity_plans` where id = ? ', [plan.id]);
    //                 linktivity_plans_id = newPlan[0].linktivity_plans_id;
    //             } else {
    //                 linktivity_plans_id = rows2[0].linktivity_plans_id;
    //                 await connection.execute(
    //                     'UPDATE linktivity_plans SET title = ?, updated_at = ? WHERE id = ?',
    //                     [plan.title, updatedAt, plan.id]
    //                 );
    //                 console.log(`Updated plan for id ${plan.id}`);
    //             }

    //             for (const priceItem of plan.price_information_items) {
    //                 for (const unit_items of priceItem.unit_items) {
    //                     if (rows2.length > 0) { // ตรวจสอบว่ามีค่าหรือไม่
    //                         const linktivity_id = rows2[0].linktivity_id;

    //                         if (linktivity_id != null && linktivity_plans_id != null) {
    //                             const [rows3] = await connection.execute(
    //                                 'SELECT * FROM `linktivity_price_information_items` WHERE linktivity_id = ? AND linktivity_plans_id = ? AND id = ? AND name = ?',
    //                                 [linktivity_id, linktivity_plans_id, unit_items.id, unit_items.name]
    //                             );
                
    //                             if (rows3.length === 0) {
    //                                 console.log("Inserting new item: ", unit_items.id, unit_items.name, linktivity_id, linktivity_plans_id);
                                   
    //                                 await connection.execute(
    //                                     'INSERT INTO linktivity_price_information_items (linktivity_id, linktivity_plans_id, id, name, original_amount, display_amount, original_net, display_net, can_be_booking_independ, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
    //                                     [linktivity_id, linktivity_plans_id, unit_items.id, unit_items.name, unit_items.original_amount, unit_items.display_amount, unit_items.original_net, unit_items.display_net, unit_items.can_be_booking_independ, createdAt, updatedAt]
    //                                 );
    //                                 if (plan.required_fields_upon_booking.length > 0) {
    //                                     await connection.execute(
    //                                         'UPDATE linktivity_price_information_items SET required_fields_upon_booking = ? WHERE linktivity_id = ? AND linktivity_plans_id = ? AND id = ? AND name = ?',
    //                                         [1, linktivity_id, linktivity_plans_id, unit_items.id, unit_items.name]
    //                                     );
    //                                 }
    //                             } else {
    //                                 console.log("Updating existing item: ", unit_items.id, unit_items.name, linktivity_id, linktivity_plans_id);
    //                                 await connection.execute(
    //                                     'UPDATE linktivity_price_information_items SET original_amount = ?, display_amount = ?, original_net = ?, display_net = ?, can_be_booking_independ = ?, updated_at = ? WHERE linktivity_id = ? AND linktivity_plans_id = ? AND id = ? AND name = ?',
    //                                     [unit_items.original_amount, unit_items.display_amount, unit_items.original_net, unit_items.display_net, unit_items.can_be_booking_independ, updatedAt, linktivity_id, linktivity_plans_id, unit_items.id, unit_items.name]
    //                                 );
    //                                 if (plan.required_fields_upon_booking.length > 0) {
    //                                     await connection.execute(
    //                                         'UPDATE linktivity_price_information_items SET required_fields_upon_booking = ? WHERE linktivity_id = ? AND linktivity_plans_id = ? AND id = ? AND name = ?',
    //                                         [1, linktivity_id, linktivity_plans_id, unit_items.id, unit_items.name]
    //                                     );
    //                                 }
                
    //                                 const [rows4] = await connection.execute(
    //                                     'SELECT * FROM `products_plans` WHERE linktivity_plans_id = ? AND name = ? ',
    //                                     [linktivity_plans_id, unit_items.name]
    //                                 );
    //                                 if (rows4.length > 0) {
    //                                     console.log("Updating products_plans existing item: ", unit_items.original_amount, unit_items.name, linktivity_id, linktivity_plans_id);
    //                                     await connection.execute(
    //                                         'UPDATE products_plans SET original_amount = ?, updated_at = ? WHERE linktivity_plans_id = ? AND name = ?',
    //                                         [unit_items.original_amount, updatedAt, linktivity_plans_id, unit_items.name]
    //                                     );
    //                                 }
    //                             }
    //                         }
    //                     } else {
    //                         console.log("No data found for linktivity_plans with id", plan.id);
    //                     }
    //                 }
    //             }
    //         }

    //         const [updateRows, fields] = await connection.execute(
    //             'UPDATE linktivity SET status = ?, updated_at = ? WHERE id_api = ?',
    //             [status, updatedAt, id_api]
    //         );

    //         console.log(`Updated status for id_api ${id_api}`);
    //     }

    // } catch (error) {
    //     console.error('Error in main function:', error);
    // } finally {
    //     if (connection) {
    //         await connection.end(); // Close database connection properly
    //         console.log('Database connection closed.');
    //     }
    // }