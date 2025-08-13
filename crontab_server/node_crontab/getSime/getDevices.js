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
// สร้าง Token --------------------------------------------
async function createToken() {
    try {
        const bodyData = {
            client_id: 'c7cad169eb3b1609aca8ff24cf6806be',
            client_secret: '6W1fpjzYh6gg3S8nuBCwtfP2mqHh8B8hseRKbYbv',
            grant_type: 'client_credentials'
        };
        const responseTK = await axios.post('https://partners-api.airalo.com/v2/token', bodyData, {
            headers: {
                'Accept': 'application/json',
            }
        });
        const token = responseTK.data.data.access_token;
        return token;
    } catch (error) {
        console.error('Error Token:', error);
    }
}
async function main() {
    const connection = await createDatabaseConnection()
    try {
        const token = await createToken()
        const response = await axios.get(`https://partners-api.airalo.com/v2/compatible-devices`, {
            headers: { 'Accept':'application/json', 'Authorization': `Bearer ${token}` }
        });
        const data = response.data.data;
        if(data.length > 0){
            for(const item of data){
                const [rows] = await connection.execute('SELECT id, model FROM arl_devices WHERE model = ?', [item.model]);
                if(rows.length > 0){
                    if (item.model == rows[0].model) {
                        await connection.execute(
                            'UPDATE arl_devices SET model = ?, os = ?, brand = ?, name = ?, updated_at = ?  WHERE id = ?',
                            [item.model, item.os, item.brand, item.name, new Date(), rows[0].id]
                        );
                        console.log('Successfully Update Devices');
                    } else {
                        const SQL = 'INSERT INTO arl_devices ( model, os, brand, name, created_at ) VALUES (?, ?, ?, ?, ?)';
                        await connection.query(SQL, [item.model, item.os, item.brand, item.name, new Date()]);
                        console.log('Successfully Insert Devices');
                    }
                } else{
                    const SQL = 'INSERT INTO arl_devices ( model, os, brand, name, created_at ) VALUES (?, ?, ?, ?, ?)';
                    await connection.query(SQL, [item.model, item.os, item.brand, item.name, new Date(), new Date()]);
                    console.log('Successfully Insert Devices');
                }
            }
        }else{
            res.status(404).json({ error: "No data found" });
        }
    } catch (error) {
        console.error('Error:', error);
    } finally {
        // ปิดการเชื่อมต่อเมื่อไม่ใช้งาน
        if (connection) {
            await connection.end();
        }
    }
};
main();