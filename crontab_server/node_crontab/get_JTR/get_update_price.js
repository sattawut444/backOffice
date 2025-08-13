const mysql = require("mysql2/promise");
const axios = require("axios");

const pool = mysql.createPool({
  host: "192.168.100.100",
//   host: '10.100.100.100',
  user: "nooxs",
  password: "9042thas",
  database: "nooxs_new",
  waitForConnections: true,
  connectionLimit: 10,
  queueLimit: 0
});

async function retryRequest(config, retries = 3, delay = 2000) {
  for (let attempt = 1; attempt <= retries; attempt++) {
    try {
      return await axios.request(config);
    } catch (error) {
      if (attempt < retries) {
        console.log(`Retrying in ${delay / 1000} seconds...`);
        await new Promise((resolve) => setTimeout(resolve, delay * attempt));
      } else {
        throw error;
      }
    }
  }
}

async function get_datetimeNew() {
  const date = new Date();
  const bangkokOffset = 7 * 60; // UTC+7
  const localOffset = -date.getTimezoneOffset();

  const bangkokTime = new Date(date.getTime() + (bangkokOffset - localOffset) * 60000);

  const year = bangkokTime.getFullYear();
  const month = String(bangkokTime.getMonth() + 1).padStart(2, "0");
  const day = String(bangkokTime.getDate()).padStart(2, "0");
  const hours = String(bangkokTime.getHours()).padStart(2, "0");
  const minutes = String(bangkokTime.getMinutes()).padStart(2, "0");
  const seconds = String(bangkokTime.getSeconds()).padStart(2, "0");

  return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
}

async function main() {
  try {
    // ใช้ pool.query หรือ pool.execute แทน connection.execute
    const [rows] = await pool.execute("SELECT * FROM `products` WHERE `source` = ?", ["jtr"]);
          // const [rows] = await connection.execute(
        //     "SELECT * FROM `products` WHERE `code_products` = ? ",
        //     ["JPAD0169"]
        // );


    for (const product of rows) {
      let id_api = product.id_api;
       console.log("id_api",id_api)
      const currentDate = new Date();
      const bangkokOffset = 7 * 60;
      const localOffset = -currentDate.getTimezoneOffset();

      const bangkokTime = new Date(currentDate.getTime() + (bangkokOffset - localOffset) * 60000);

      const dateList = [];
      const endOf2025 = new Date('2026-01-01');
      const daysToAdd = Math.ceil((endOf2025 - bangkokTime) / (1000 * 60 * 60 * 24));

      for (let i = 0; i < daysToAdd; i++) {
        const newDate = new Date(bangkokTime);
        newDate.setDate(bangkokTime.getDate() + i);

        const year = newDate.getFullYear();
        const month = String(newDate.getMonth() + 1).padStart(2, "0");
        const day = String(newDate.getDate()).padStart(2, "0");
        dateList.push(`${year}-${month}-${day}`);
      }

      currentDate.setDate(currentDate.getDate() - 1);
      const backday = `${currentDate.getFullYear()}-${String(currentDate.getMonth() + 1).padStart(2, "0")}-${String(currentDate.getDate()).padStart(2, "0")}`;

      const updatedAt = await get_datetimeNew();

      // Soft delete old plans
      const [rowsForSoftdelete] = await pool.execute(
        "SELECT * FROM `products_plans` WHERE `products_id` = ? AND `day` < ? AND deleted_at IS NULL",
        [product.products_id, dateList[0]]
      );

      if (rowsForSoftdelete && rowsForSoftdelete.length > 0) {
        for (const item of rowsForSoftdelete) {
          await pool.execute(
            "UPDATE products_plans SET deleted_at = ?, updated_at = ? WHERE products_id = ? AND products_plans_id = ?",
            [updatedAt, updatedAt, item.products_id, item.products_plans_id]
          );
          console.log(`Deleted plan for date: ${item.day} AND plan_id: ${item.products_plans_id}`);
        }
      }

      for (const date of dateList) {
        let data = JSON.stringify({
          product_no: id_api,
          date: date,
        });

        let config = {
          method: "post",
          maxBodyLength: Infinity,
          url: "https://api.japanallpass.com/api/products/jtr_price_date",
          headers: {
            "Content-Type": "application/json",
          },
          data: data,
        };

        try {
          const response = await retryRequest(config, 3, 2000);
          const Data = response.data;
          const priceData = Data?.priceData || [];

          if (priceData.length === 0) {
            console.log(`No data found for date: ${date}`);
            continue;
          }

          const foundDate = priceData.find((item) => item.date === date);

          if (foundDate) {
            console.log(`Processing price data for date: ${foundDate.date}`);

            const [rows2] = await pool.execute(
              "SELECT * FROM `products_plans` WHERE `products_id` = ? AND `day` = ?",
              [product.products_id, foundDate.date]
            );

            const [rows3] = await pool.execute("SELECT * FROM `currency_uob`");
            const price_thb = rows3[0]?.price_thb || 1;
            const sum = (foundDate.marketPrice * price_thb).toFixed(2);

            if (rows2.length === 0) {
              await pool.execute(
                "UPDATE products_plans SET deleted_at = ?, updated_at = ? WHERE day = ? AND products_id = ?",
                [updatedAt, updatedAt, backday, product.products_id]
              );

              const insertQuery = `INSERT INTO products_plans (products_id, product_no, day, name, original_amount, initial_price, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)`;
              const [insertResult] = await pool.execute(insertQuery, [
                product.products_id,
                product.id_api,
                date,
                "date",
                foundDate.marketPrice,
                sum,
                updatedAt,
                updatedAt,
              ]);

              console.log("INSERT successful, plan_id:", insertResult.insertId);
            } else {
              const [updateResult] = await pool.execute(
                "UPDATE products_plans SET original_amount = ?, initial_price = ?, product_no = ?, updated_at = ? WHERE products_id = ? AND `day` = ?",
                [foundDate.marketPrice, sum, product.id_api, updatedAt, product.products_id, foundDate.date]
              );

              console.log("UPDATE successful for plan_id with date:", foundDate.date);
            }
          } else {
            await pool.execute(
              "UPDATE products_plans SET deleted_at = ?, updated_at = ? WHERE day < CURDATE() AND products_id = ?",
              [updatedAt, updatedAt, product.products_id]
            );
            console.log(`No price data found for date: ${date}`);
          }
        } catch (error) {
          console.error("Error making API request:", error);
        }
      }
    }

    // ปิด pool หลังจากจบงาน (ถ้าโปรแกรมจะจบ)
    await pool.end();
  } catch (error) {
    console.error("Error in main function:", error);
  }
}

main();
