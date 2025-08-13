const mysql = require("mysql2/promise");
const moment = require("moment-timezone");

async function createDatabaseConnection() {
    try {
        const connection = await mysql.createConnection({
            host: "192.168.100.100",
            user: "nooxs",
            password: "9042thas",
            database: "nooxs_new",

            // host: '10.100.100.100',
            // user: "nooxs",
            // password: "9042thas",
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
        throw error;
    }
}

async function update_list_products() {
    let connection;
    try {
        // สร้างการเชื่อมต่อ
        connection = await createDatabaseConnection();

        // ดึงข้อมูลทั้งหมดจาก products
        const [products] = await connection.query(`
            SELECT products_id, code_products, status
            FROM products WHERE source != ?
        `, ['customize']);

        if (products.length === 0) {
            throw new Error("No products found in the database");
        }

        // ดึงข้อมูลทั้งหมดจาก products_plans (สมมติว่ามี products_id ด้วย)
        const [plans] = await connection.query(`
            SELECT products_id, products_plans_id, day, name
            FROM products_plans
        `);

        // ดึงข้อมูลทั้งหมดจาก list_products
        const [listProducts] = await connection.query(`
            SELECT products_id, products_plans_id, code_products, code_products_plans, name_product, status, created_at, updated_at 
            FROM list_products
        `);

        // หาคู่ที่ขาดไปใน list_products โดยเปรียบเทียบกับ products_plans
        const missingPairs = plans.filter(
            (plan) =>
                !listProducts.some(
                    (lp) =>
                        lp.products_id === plan.products_id &&
                        lp.products_plans_id === plan.products_plans_id
                )
        );

        // อัปเดต list_products ด้วยข้อมูลที่ขาดไป
        for (const plan of missingPairs) {
            // หา product ที่ตรงกับ products_id
            const product = products.find(
                (p) => p.products_id === plan.products_id
            );
            if (!product) {
                console.log(
                    `Skipping products_plans_id=${plan.products_plans_id} because products_id=${plan.products_id} not found in products`
                );
                continue;
            }

            // หา code_products_plans ล่าสุดของ products_id นี้
            const existingPlans = listProducts
                .filter((lp) => lp.products_id === plan.products_id)
                .sort((a, b) => {
                    const numA = parseInt(
                        a.code_products_plans.split("-")[1] || 0
                    );
                    const numB = parseInt(
                        b.code_products_plans.split("-")[1] || 0
                    );
                    return numB - numA; // เรียงจากมากไปน้อย
                });

            const lastCodeNum =
                existingPlans.length > 0
                    ? parseInt(
                          existingPlans[0].code_products_plans.split("-")[1] ||
                              0
                      )
                    : 0;
            const newCodeNum = lastCodeNum + 1;
            const newCodeProductsPlans = `${product.code_products}-${newCodeNum}`;

            // สร้าง name_product โดยรวม day และ name
            const nameProduct = `${plan.day} - ${plan.name}`;

            // กำหนดวันที่ปัจจุบัน
            const currentDateTime = moment().format("YYYY-MM-DD HH:mm:ss");

            // เพิ่มข้อมูลใหม่
            await connection.query(
                "INSERT INTO list_products (products_id, products_plans_id, code_products, code_products_plans, name_product, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
                [
                    plan.products_id,
                    plan.products_plans_id,
                    product.code_products,
                    newCodeProductsPlans,
                    nameProduct,
                    product.status,
                    currentDateTime,
                    currentDateTime,
                ]
            );
            console.log(
                `Added: products_id=${plan.products_id}, products_plans_id=${plan.products_plans_id}, code_products=${product.code_products}, code_products_plans=${newCodeProductsPlans}, name_product=${nameProduct}, status=${product.status}, created_at=${currentDateTime}, updated_at=${currentDateTime}`
            );

            // อัปเดต listProducts เพื่อใช้ในลูปถัดไป
            listProducts.push({
                products_id: plan.products_id,
                products_plans_id: plan.products_plans_id,
                name_product: nameProduct,
                code_products: product.code_products,
                code_products_plans: newCodeProductsPlans,
                status: product.status,
                created_at: currentDateTime,
                updated_at: currentDateTime,
            });
        }

        if (missingPairs.length === 0) {
            console.log("No new pairs to add to list_products");
        } else {
            console.log(
                `Successfully added ${missingPairs.length} new pairs to list_products`
            );
        }
    } catch (error) {
        console.error("Error updating list_products:", error);
        throw error;
    } finally {
        if (connection) {
            await connection.end();
            console.log("Database connection closed.");
        }
    }
}

// รันฟังก์ชัน
update_list_products().catch((err) => console.error(err));
// ถ้าต้องการทดสอบฟังก์ชัน
createDatabaseConnection();