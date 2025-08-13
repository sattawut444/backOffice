const mysql = require("mysql2/promise");
const axios = require("axios");

// ฟังก์ชันสำหรับสร้างการเชื่อมต่อฐานข้อมูล
async function createDatabaseConnection() {
    try {
        const connection = await mysql.createConnection({
            host: '192.168.100.100',
            // host: "10.100.100.100",
            user: "nooxs",
            password: "9042thas",
            database: "nooxs_new",
        });
        console.log("Connected to the database!");
        return connection;
    } catch (error) {
        console.error("Error connecting to the database:", error);
        throw error; // โยนข้อผิดพลาดเพื่อให้ฟังก์ชันที่เรียกใช้งานจัดการต่อ
    }
}

// ฟังก์ชันหลัก
async function main() {
    let connection;
    try {
        connection = await createDatabaseConnection();

        const [rows] = await connection.execute(
            "SELECT * FROM `order` WHERE `status` = 3 AND `status_mail` = 0"
        );

        for (let row of rows) {
            try {
                console.log(row.number_order);

                let data = JSON.stringify({
                    number_order: row.number_order,
                });

                let config = {
                    method: "post",
                    maxBodyLength: Infinity,
                    url: "https://api.japanallpass.com/api/order/oreder_receipt",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    data: data,
                };

                const response = await axios.request(config);

                if (response.status === 200) {
                    console.log(
                        `Order ${row.number_order} processed successfully.`
                    );

                    await connection.execute(
                        "UPDATE `order` SET `status` = 4 WHERE `number_order` = ?",
                        [row.number_order]
                    );
                    console.log(
                        `Order ${row.number_order} updated to status 4.`
                    );
                } else {
                    console.log(
                        `Order ${row.number_order} response status: ${response.status}`
                    );
                }
            } catch (error) {
                console.error(
                    `Error processing order ID ${row.order_id}:`,
                    error
                );
            }
        }
    } catch (error) {
        console.error("Error during database operation:", error);
    } finally {
        if (connection) {
            await connection.end();
            console.log("Database connection closed.");
        }
    }
}

main().catch((error) => {
    console.error("Unexpected error:", error);
});
