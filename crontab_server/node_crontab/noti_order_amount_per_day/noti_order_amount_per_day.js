const axios = require('axios');
const mysql = require('mysql2/promise');

// ฟังก์ชันสำหรับสร้างการเชื่อมต่อฐานข้อมูล ----------------------------
async function createDatabaseConnection() {
    try {
      const connection = await mysql.createConnection({
        host: '192.168.100.100',
        // host: '10.100.100.100',
        user: 'nooxs',
        password: '9042thas',
        database: 'nooxs_new'

        // host: '127.0.0.1',
        // user: 'root',
        // password: '',
        // database: 'nooxs_new'
      });
  
      console.log('Connected to the database!');
      return connection;
    } catch (error) {
      console.error('Error connecting to the database:', error);
      throw error; // โยนข้อผิดพลาดเพื่อให้ฟังก์ชันที่เรียกใช้งานจัดการต่อ
    }
}
async function sendReqToTelegram(message) {
    try {
          const TOKEN = "7447811736:AAGTyXLpY4rYobsRjkuGTsxg2K8N0CdhTik"; // API Token ของบอท
          const CHAT_ID = "-4641529570";

          const url = `https://api.telegram.org/bot${TOKEN}/sendMessage`;
          const payload = {
            chat_id: CHAT_ID,
            text: message,
            parse_mode: "HTML", // ✅ ใช้ HTML Mode แต่ไม่ใช้ <br>
          };

          try {
            const response = await axios.post(url, payload);
            console.log("📩 Message sent successfully:", response.data);
          } catch (error) {
            console.error("❌ Error sending message:", error.response?.data || error.message);
          }

    } catch (error) {
        console.error('Error:', error);
        throw error;
    }
}

async function main() {
    // connect DB 
    const connection = await createDatabaseConnection()
    try{
        const now = new Date();
        // ปรับเวลา +7 ชั่วโมง (Bangkok = UTC+7)
        const bangkokTime = new Date(now.getTime() + (7 * 60 * 60 * 1000));
        // สร้างรูปแบบ YYYY-MM-DD
        const yyyy = bangkokTime.getUTCFullYear();
        const mm = String(bangkokTime.getUTCMonth() + 1).padStart(2, '0');
        const dd = String(bangkokTime.getUTCDate()).padStart(2, '0');
        const dayStr = `${yyyy}-${mm}-${dd}`;

        const [rows1] = await connection.execute(`
            SELECT SUM(sum_price) AS total_sum_price
            FROM \`order\`
            WHERE status = 4
            AND DATE(created_at) = ?
        `,[dayStr]);

        const [rows2] = await connection.execute(`
          SELECT SUM(sum_price) AS total_sum_price
          FROM \`order\`
          WHERE status = 4
          AND channel_code = 'CC'
          AND DATE(created_at) = ?
      `,[dayStr]);

        const [rows3] = await connection.execute(`
          SELECT SUM(sum_price) AS total_sum_price
          FROM \`order\`
          WHERE status = 4
          AND channel_code = 'PPQR'
          AND DATE(created_at) = ?
      `,[dayStr]);

      const [rows4] = await connection.execute(`
        SELECT SUM(sum_price) AS total_sum_price
        FROM \`order\`
        WHERE status = 4
        AND channel_code = 'QR'
        AND DATE(created_at) = ?
    `,[dayStr]);

    const [rows5] = await connection.execute(`
      SELECT SUM(sum_price) AS total_sum_price
      FROM \`order\`
      WHERE status = 4
      AND channel_code = 'utrip'
      AND DATE(created_at) = ?
  `,[dayStr]);

    const [rows6] = await connection.execute(`
      SELECT SUM(sum_price) AS total_sum_price
      FROM \`order\`
      WHERE status = 4
      AND channel_code = 'opn'
      AND DATE(created_at) = ?
  `,[dayStr]);
    
        const total = rows1[0].total_sum_price || 0;
        const total_cc_2c2p = rows2[0].total_sum_price || 0;
        const total_ppqr_2c2p = rows3[0].total_sum_price || 0;
        const total_qr_2c2p = rows4[0].total_sum_price || 0;
        const utrip = rows5[0].total_sum_price || 0;
        const opn = rows6[0].total_sum_price || 0;
        const message = 
        `🛍️ <b>รายงานยอดขายประจำวัน</b>\n` +
        `---------------------------------------\n` +
        `\u2003📅 Date: ${dayStr}\n` +
        `---------------------------------------\n` +
        `\u2003💴 <b>Credit 2C2P:</b> ${total_cc_2c2p.toString().replace(/\d(?=(\d{3})+\.)/g, '$&,')} ฿\n` +
        `\u2003💴 <b>PPQR 2C2P:</b> ${total_ppqr_2c2p.toString().replace(/\d(?=(\d{3})+\.)/g, '$&,')} ฿\n` +
        `\u2003💴 <b>QR 2C2P:</b> ${total_qr_2c2p.toString().replace(/\d(?=(\d{3})+\.)/g, '$&,')} ฿\n` +
        `\u2003💴 <b>Utrip:</b> ${utrip.toString().replace(/\d(?=(\d{3})+\.)/g, '$&,')} ฿\n` +
        `\u2003💴 <b>Omise:</b> ${opn.toString().replace(/\d(?=(\d{3})+\.)/g, '$&,')} ฿\n` +
        `---------------------------------------\n` +
        `💰 <b>ยอดขายรวม:</b> ${total.replace(/\d(?=(\d{3})+\.)/g, '$&,')} บาท\n\n`;
        await sendReqToTelegram(message);

    }catch (error) {
        console.error('Error:', error);
    } finally {
        // ปิดการเชื่อมต่อเมื่อไม่ใช้งาน
        if (connection) {
            await connection.end();
        }
    }
};
main();