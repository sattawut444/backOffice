const axios = require('axios');
const mysql = require('mysql2/promise');
const { parse } = require('csv-parse/sync');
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
async function processData(connection,sheetId,sheetName,value,vat,gid) {
    try {
        // API Google Sheet 
        const url = `https://docs.google.com/spreadsheets/d/${sheetId}/export?format=csv&gid=${gid}`;
        let apiData = []
        let sqlData = []
        try {
            const [rows] = await connection.execute(`SELECT pk_id FROM vc_packages`,);
            const res = await axios.get(url);
            const csvData = res.data;
        
            const records = parse(csvData, {
              columns: true,
              skip_empty_lines: true,
            });
        
            // console.log('✅ ข้อมูลจาก Google Sheet:');
            // console.log("Interface Name:", records[0]['Interface Name']);
            apiData.push(...records);
            sqlData.push(...rows);
            return { apiData, sqlData };
        } catch (err) {
            console.error('❌ Error loading sheet:', err.message);
        }
        
    } catch (error) {
        console.error('Error:', error);
        throw error;
    }
}
async function createData(connection, apiData, sqlData) {
    try {
        const UpdateData = apiData.filter(apiItem =>
            sqlData.some(sqlItem => sqlItem.pk_id === apiItem['Interface Name'])
        );
        // console.log('UpdateData:', UpdateData)
        const InsertData = apiData.filter(apiItem => 
            !sqlData.some(sqlItem => sqlItem.pk_id === apiItem['Interface Name'])
        );
        // console.log('InsertData:', InsertData)
        const DeleteData = sqlData.filter(sqlItem => 
            !apiData.some(apiItem => apiItem['Interface Name'] === sqlItem.pk_id)
        );
        // console.log('DeleteData:', DeleteData)
        if (UpdateData.length > 0) {
            for(const item of UpdateData){
                // console.log('UpdateData:', item)
                const SQL = `UPDATE vc_packages SET name = ?, price = ?, discount = ?, wholesale_price = ?,data = ?, data_details = ?, resource = ?, brand = ?, type = ?, totalGB = ?, validity_date = ?, usage_days_count = ?, cut_off_time = ?, apn = ?, activate_within = ?, check_usage = ?, remark = ?, 4G_5G = ?, supported_countries = ?, network = ?, system =?, updated_at = NOW() WHERE pk_id = ?`;
                const values = [
                    item['Product Name'], item.Price, 0, 0,item['Data'], item['Data Detail'], item['Roaming Resource'], item.Provider, 
                    item['Data Type'], item.Data, item.Validity, item['Activation Policy'], item['Validation Policy'], item.apn, 
                    item['Activate Within'], item['Checking Usage'], item.Remark, item['Network Type'], item['Supported Countries'], 
                    item.Network, `Roaming ${item['Data Type']}`, item['Interface Name']
                ];
                await connection.query(SQL, values); // อัปเดตข้อมูลในแต่ละรายการ
                // console.log(`Updated Package ID: ${item['Interface Name']} Price: ${item.Price}`);
            }
        }
        if (InsertData.length > 0) {
            for(const item of InsertData){
                // console.log('InsertData:', Number(item.price))
                const SQL = `INSERT INTO vc_packages (pk_id, name, price, discount, wholesale_price,data = ?, data_details, resource, brand, type, totalGB, validity_date, usage_days_count, cut_off_time, apn, activate_within, check_usage, remark, 4G_5G, supported_countries, network, system, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())`;
                const values = [
                    item['Interface Name'], item['Product Name'], parseInt(item.Price, 10), 0, 0,item['Data'], item['Data Detail'], item['Roaming Resource'], 
                    item.Provider, item['Data Type'], item.Data, item.Validity, item['Activation Policy'], item['Validation Policy'],
                    item.apn, item['Activate Within'], item['Checking Usage'], item.Remark, item['Network Type'], item['Supported Countries'], 
                    item.Network, `Roaming ${item['Data Type']}`
                ];
                await connection.query(SQL, values); // แทรกข้อมูลในแต่ละรายการ
                // console.log(`Inserted Package ID: ${item.pk_id}`)
            }
        }
        if (DeleteData.length > 0) {
            const pkIds = DeleteData.map(item => item.pk_id);  // สร้าง array ของ pk_id ที่ต้องการลบ
            const SQL = `DELETE FROM vc_packages WHERE pk_id IN (?)`;
            await connection.query(SQL, [pkIds]);  // ลบ pk_id ทั้งหมดในครั้งเดียว
            // console.log('Deleted Packages:', pkIds.length, 'records');
        }
        return 'Successfully';
    } catch (error) {
        console.error('Error processing data:', error);
        throw error;
    }
}
async function main() {
    // connect DB 
    const connection = await createDatabaseConnection()
    try {
        const sheetId = '1PaTuylFbGsVwVPMugdXQE35J-H3eo8z8cMv_WBUPjyU';
        const sheetName1 = '21-4-68';
        const Vacay = await processData(connection,sheetId,sheetName1,'Roaming',0,0);
        const resultVacay = await createData(connection, Vacay.apiData, Vacay.sqlData);
        console.log('อัพเดทข้อมูล Vacay สำเร็จ: ')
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