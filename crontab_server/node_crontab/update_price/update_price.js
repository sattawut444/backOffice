const mysql = require("mysql2/promise");
const moment = require("moment-timezone");

async function createDatabaseConnection() {
    try {
        const connection = await mysql.createConnection({
            host: "192.168.100.100",
            // host: '10.100.100.100',
            user: "nooxs",
            password: "9042thas",
            database: "nooxs_new",
            // database: "nooxs",

            // host: '127.0.0.1',
            // user: 'root',
            // password: '',
            // database: 'nooxs_new'
        });

        console.log("Connected to the database!");
        return connection;
    } catch (error) {
        console.error("Error connecting to the database:", error);
        throw error; // Throw the error to be handled in the calling function
    }
}

function InFlashsaleTime(
    promotion_start_date,
    promotion_start_time,
    promotion_end_date,
    promotion_end_time
){
    const currentDate = new Date();
    const startDate = new Date(promotion_start_date);
    const startTime = promotion_start_time;
    const endDate = new Date(promotion_end_date);
    const endTime = promotion_end_time;

    const [startHours, startMinutes, startSeconds] = startTime
        .split(":")
        .map(Number);
    const [endHours, endMinutes, endSeconds] = endTime
        .split(":")
        .map(Number);

    startDate.setHours(startHours, startMinutes, startSeconds);
    endDate.setHours(endHours, endMinutes, endSeconds);

    return currentDate >= startDate && currentDate <= endDate;
}

async function main() {
    // Connect to the DB
    const connection = await createDatabaseConnection();
    try {
        const current_datetime = moment
            .tz("Asia/Bangkok")
            .format("YYYY-MM-DD HH:mm:ss");
        const Y = moment().format("YYYY");
        const M = moment().format("MM");
        const tableName = `log_price_${Y}_${M}`;
        console.log("Table name: ", tableName);
        // Check if the table exists, if not, create it
        const [result] = await connection.query(
            `SHOW TABLES LIKE '${tableName}'`
        );
        if (result.length === 0) {
            const createTableSql = `
                CREATE TABLE ${tableName} (
                    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    products_id INT(11) NOT NULL,
                    products_plans_id INT(11) NOT NULL,
                    original_amount INT(11) NOT NULL,
                    usd_price DECIMAL(10,2) NOT NULL,
                    initial_price DECIMAL(10,2) NOT NULL,
                    price DECIMAL(10,2) NOT NULL,
                    flash_sale_price DECIMAL(10,2) NOT NULL,
                    discount DECIMAL(10,2) NOT NULL,
                    rate_jap DECIMAL(10, 4) NOT NULL,
                    created_at DATETIME NOT NULL,
                    updated_at DATETIME NOT NULL
                )
            `;
            await connection.execute(createTableSql);
            console.log(`Table ${tableName} created successfully`);
        }

        // Fetch the currency prices
        const [usepricers] = await connection.query(
            "SELECT * FROM currency_uob WHERE currency_id = 1"
        );
        const [usepricers1] = await connection.query(
            "SELECT * FROM currency_uob WHERE currency_id = 2"
        );

        console.log("Price THB: ", usepricers[0].price_thb);

        const [products] = await connection.query("SELECT * FROM products");
        for (let item of products) {
            // const [products_main_categories] = await connection.query(
            //     "SELECT * FROM products_main_categories WHERE products_id = ?",
            //     [item.products_id]
            // );
            let discount = 0.02;


            // if (products_main_categories.length > 0) {
            //     let products_main_categories_discount =
            //         products_main_categories[0].discount;
            //     if (products_main_categories_discount != 0.0) {
            //         discount = products_main_categories_discount;
            //     } else {
            //         const [main_categories] = await connection.query(
            //             "SELECT * FROM main_categories WHERE main_categories_id  = ?",
            //             [products_main_categories[0].main_categories_id]
            //         );
            //         if (main_categories[0].discount > 0) {
            //             discount = main_categories[0].discount;
            //         }
            //     }
            // }

            // discount = discount / 100;

            const [products_plans] = await connection.query(
                "SELECT * FROM products_plans WHERE products_id = ?",
                [item.products_id]
            );
            for (let plan of products_plans) {
                let original_amount = plan.original_amount;
                let price = plan.price;
                let flash_sale_price = 0;
                if (
                    ( item.promotion_start_date && item.promotion_start_time && item.promotion_end_date && item.promotion_end_time ) &&
                    InFlashsaleTime(item.promotion_start_date, item.promotion_start_time, item.promotion_end_date, item.promotion_end_time)
                ) {
                    flash_sale_price = plan.flash_sale_price
                }
                let usd_price = plan.usd_price;
                let initial_price = 0;

                // Calculate initial price based on original_amount or usd_price
                if (original_amount > 0) {
                    initial_price = original_amount * usepricers[0].price_thb;

                    // console.log("Initial price in THB (from original_amount): ", initial_price);
                } else if (usd_price !== 0.0) {
                    initial_price = usd_price * usepricers1[0].price_thb;
                    // console.log("Initial price in THB (from usd_price): ", initial_price);
                }

                const priceA = initial_price * discount; // Assuming 'discount' is defined earlier in your code

                let priceB = 0;
                if(item.products_id == 1173){
                    priceB = initial_price + (initial_price * 0.03);
                }else if(item.source == "hotel_hokuto"){
                    priceB = initial_price ;
                }else{
                    priceB = initial_price - priceA; // The discounted price
                }

                const products_plans_id = plan.products_plans_id;

                //ดึงค่าอัตราเงินเยน
                let [rate_jap] = await connection.query(
                    "SELECT price_thb FROM currency_uob WHERE currency_id = 1",
                );
                rate_jap = rate_jap[0].price_thb;
                // // Log calculations
                // console.log("Initial price THB: ", initial_price);
                // console.log("Discount percentage: ", discount);
                // console.log("Price after discount (priceA) in THB: ", priceA);
                console.log("Product Id: ", item.products_id);
                console.log("Product plan Id: ", plan.products_plans_id);
                console.log("Initial Price: ", priceB); // corrected log
                console.log("Promotion Price: ", price);
                console.log("Flashsale Price :", flash_sale_price);
                console.log("Rate Yen Japan :", rate_jap);
                try {
                    // Update the initial price in the products_plans table
                    await connection.execute(
                        "UPDATE products_plans SET initial_price = ?, updated_at = ? WHERE products_plans_id = ?",
                        [priceB, current_datetime, products_plans_id]
                    );

                    // Insert log entry into the log_price table
                    const insertSql = `
                        INSERT INTO ${tableName}
                        (products_id, products_plans_id, original_amount, usd_price, initial_price, price, flash_sale_price, discount, rate_jap, created_at, updated_at)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    `;
                    await connection.execute(insertSql, [
                        item.products_id, // The product ID (assuming it's available in the current scope)
                        products_plans_id, // The products_plans_id for the current plan
                        original_amount, // The original amount for the plan
                        usd_price, // The USD price for the plan
                        priceB, // The calculated initial price after discount
                        price,
                        flash_sale_price,
                        discount, // The discount value
                        rate_jap, //The JP currency rate
                        current_datetime, // The current datetime for created_at
                        current_datetime, // The current datetime for updated_at
                    ]);

                    console.log(
                        `Successfully updated and inserted log for products_plans_id: ${products_plans_id}`
                    );
                } catch (error) {
                    console.error(
                        `Error updating and inserting log for products_plans_id ${products_plans_id}:`,
                        error
                    );
                }


        }
    }
    } catch (error) {
        console.error("Error:", error);
    } finally {
        // Close the connection when no longer needed
        if (connection) {
            await connection.end();
            console.log("Database connection closed.");
        }
    }
}

main();
