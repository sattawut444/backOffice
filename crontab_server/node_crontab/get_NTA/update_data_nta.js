const mysql = require('mysql2/promise');
const axios = require('axios');
const xml2js = require('xml2js');
const { URLSearchParams } = require('url');


async function createDatabaseConnection() {
    try {
        const connection = await mysql.createConnection({
            host: '192.168.100.100',
            // host: '10.100.100.100',
            user: 'nooxs',
            password: '9042thas',
            database: 'nooxs_new'
        });

        console.log('Connected to the database!');
        return connection;
    } catch (error) {
        console.error('Error connecting to the database:', error);
        throw error; // Rethrow the error for further handling
    }
}



async function main() {
    const connection = await createDatabaseConnection();
    try {
        const [rows] = await connection.execute('SELECT * FROM `nta`');

        for (let product of rows) {
            const formData = new URLSearchParams();
            formData.append('LOGIN_ID', 'account@japanallpass.com');
            formData.append('PASSWORD', 'Jap9292!');
            formData.append('DATA', `<REQUEST><TICKET_KIND_NO>${product.id_index}</TICKET_KIND_NO></REQUEST>`);

            try {
                const response = await axios.post(
                    'https://jrpass.nta.co.jp/get_ticket_price.aspx',
                    formData.toString(),
                    {
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'Cookie': 'ASP.NET_SessionId=i51hbrlwltct4sqhxae1fofo',
                        },
                        withCredentials: true,
                    }
                );

                // Parse the XML response to JSON
                const parser = new xml2js.Parser({ explicitArray: false, trim: true });
                const result = await new Promise((resolve, reject) => {
                    parser.parseString(response.data, (error, result) => {
                        if (error) {
                            reject(error);
                        } else {
                            resolve(result);
                        }
                    });
                });

                console.log('Parsed response:', JSON.stringify(result, null, 2));

                const ticketData = result.RESPONSE?.TICKET;
                if (!ticketData) {
                    console.error(`No ticket data found for product id_index: ${product.id_index}`);
                    continue; // Skip this product and move to the next one
                }

                const ticketArray = Array.isArray(ticketData) ? ticketData : [ticketData];
                const currentDate = new Date();

                try {
                    for (const ticket of ticketArray) {
                        if (!ticket.DAYS) {
                            console.error(`Missing DAYS for product id_index: ${product.id_index}, ticket:`, ticket);
                            continue; // Skip this ticket
                        }

                        const query = `UPDATE nta_plans SET days = ?, ordinary_ad = ?, ordinary_ch = ?, green_ad = ?, green_ch = ?, period_start = ?, period_end = ?, updated_at = ? WHERE id_index = ? and days = ?`;
                        const params = [
                            ticket.DAYS,
                            ticket.ORDINARY_AD,
                            ticket.ORDINARY_CH,
                            ticket.GREEN_AD,
                            ticket.GREEN_CH,
                            ticket.PERIOD_START,
                            ticket.PERIOD_END,
                            currentDate,
                            product.id_index,
                            ticket.DAYS
                        ];

                        const [rows2] = await connection.execute('SELECT * FROM `nta_plans` WHERE id_index = ? AND days = ?', [product.id_index, ticket.DAYS]);

                        if (rows2.length > 0) {
                            if(rows2[0].nta_plans_id == 1 || rows2[0].nta_plans_id == 2 || rows2[0].nta_plans_id == 3){
                                const [query3] = await connection.execute('SELECT * FROM `products_plans` WHERE nta_plans_id = ? ', [rows2[0].nta_plans_id]);
                                if(query3.length > 0){
                                    for (let item of query3) {
                                        if(item.products_id === 368){
                                            const query2 = `UPDATE products_plans SET original_amount = ?, updated_at = ? WHERE nta_plans_id = ? and name = ? and day = ? and products_id = ?`;
                                            const params2 = [
                                                ticket.GREEN_AD,
                                                currentDate,
                                                rows2[0].nta_plans_id,
                                                "Adult",
                                                ticket.DAYS,
                                                item.products_id
                                            ];

                                            const query3 = `UPDATE products_plans SET original_amount = ?, updated_at = ? WHERE nta_plans_id = ? and name = ? and day = ? and products_id = ?`;
                                            const params3 = [
                                                ticket.GREEN_CH,
                                                currentDate,
                                                rows2[0].nta_plans_id,
                                                "Child",
                                                ticket.DAYS,
                                                item.products_id

                                            ];

                                            await connection.query(query2, params2);
                                            await connection.query(query3, params3);

                                        }else{
                                            const query2 = `UPDATE products_plans SET original_amount = ?, updated_at = ? WHERE nta_plans_id = ? and name = ? and day = ? and products_id = ?`;
                                            const params2 = [
                                                ticket.ORDINARY_AD,
                                                currentDate,
                                                rows2[0].nta_plans_id,
                                                "Adult",
                                                ticket.DAYS,
                                                item.products_id
                                            ];

                                            const query3 = `UPDATE products_plans SET original_amount = ?, updated_at = ? WHERE nta_plans_id = ? and name = ? and day = ? and products_id = ?`;
                                            const params3 = [
                                                ticket.ORDINARY_CH,
                                                currentDate,
                                                rows2[0].nta_plans_id,
                                                "Child",
                                                ticket.DAYS,
                                                item.products_id

                                            ];

                                            await connection.query(query2, params2);
                                            await connection.query(query3, params3);

                                        }
                                    }
                                }



                            }else{
                                const query2 = `UPDATE products_plans SET original_amount = ?, updated_at = ? WHERE nta_plans_id = ? and name = ? and day = ? `;
                                const params2 = [
                                    ticket.ORDINARY_AD,
                                    currentDate,
                                    rows2[0].nta_plans_id,
                                    "Adult",
                                    ticket.DAYS
                                ];

                                const query3 = `UPDATE products_plans SET original_amount = ?, updated_at = ? WHERE nta_plans_id = ? and name = ? and day = ?`;
                                const params3 = [
                                    ticket.ORDINARY_CH,
                                    currentDate,
                                    rows2[0].nta_plans_id,
                                    "Child",
                                    ticket.DAYS
                                ];

                                await connection.query(query2, params2);
                                await connection.query(query3, params3);
                            }

                        }

                        // Execute the query for nta_plans
                        await connection.query(query, params);
                    }

                } catch (dbError) {
                    console.error('Error inserting into database:', dbError);
                }

            } catch (axiosError) {
                console.error('Error making axios request:', axiosError);
            }

            console.log('Id Index successfully updated:', product.id_index);
        }
    } catch (error) {
        console.error('Error in main function:', error);
    } finally {
        await connection.end();
    }
}


main();


