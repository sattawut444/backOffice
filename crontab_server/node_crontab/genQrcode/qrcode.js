const mysql = require('mysql2/promise');
const QRCode = require('qrcode');
const fs = require('fs');
const path = require('path');
const axios = require('axios');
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
async function generatedQRcode(data) {
  try {
    const lpa = data[0].lpa;
    console.log(lpa);
  
    // กำหนดเส้นทางของโฟลเดอร์และไฟล์ที่จะบันทึก QR Code
    const folderPath = path.resolve('/home/vhost/nooxs/api/fileall/', `${data[0].number_order}`, 'qrCode_ESIM', `${data[0].order_traveler_id}`);
    const filePath = path.join(folderPath, `${data[0].iccid}.png`);
  
    // สร้างโฟลเดอร์ถ้ายังไม่มีอยู่
    if (!fs.existsSync(folderPath)) {
      fs.mkdirSync(folderPath, { recursive: true });
      console.log(`Directory created at: ${folderPath}`);
    }
  
    // สร้าง QR Code และบันทึกเป็นไฟล์
    await QRCode.toFile(filePath, lpa, {
      width: 1000,
      color: {
        dark: '#000000',  // สีของจุดใน QR Code
        light: '#ffffff'  // สีพื้นหลังของ QR Code
      }
    });
  
    // เช็คว่ามีไฟล์ PNG ถูกสร้างขึ้นหรือไม่
    if (fs.existsSync(filePath)) {
      return filePath; // ส่งกลับที่อยู่ไฟล์ถ้าถูกสร้างสำเร็จ
    } else {
      console.log('Failed to generate QR Code');
      return 0; // ถ้าไม่เจอไฟล์ที่ถูกสร้างขึ้น
    }
  
  } catch (error) {
    console.error('Error:', error);
    return false;
  }
}
async function orderDetail(vc_order_id, response, connection) {
  try {
    // เช็คว่า iccid และ lpa ไม่ใช่ค่าว่าง หรือ undefined
    if (!response.data.esims.iccid || !response.data.esims.lpa || response.data.esims.iccid.trim() === '' || response.data.esims.lpa.trim() === '') {
      return false;  // ค่า iccid หรือ lpa เป็นช่องว่างหรือไม่ได้ถูกกำหนด
    } else {
      // ดำเนินการ INSERT ข้อมูลลงใน vc_orderdetail
      const result = await connection.query(
        `INSERT INTO vc_orderdetail 
          (vc_order_id, orderId, iccid, smdpAddress, activationCode, lpa, accessPointName, phoneNumber, rechargeable, valid, resellerCost, created_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())`,
        [
          vc_order_id,        
          response.data.esims.orderId,            
          response.data.esims.iccid,              
          response.data.esims.smdpAddress,       
          response.data.esims.activationCode,    
          response.data.esims.lpa,               
          response.data.esims.accessPointName,    
          response.data.esims.phoneNumber,        
          response.data.esims.rechargeable,      
          response.data.esims.valid,              
          response.data.esims.resellerCost        
        ]
      );
      console.log('result: ',result)
      if(result) { // ตรวจสอบว่า query สำเร็จหรือไม่
        // ดึงข้อมูล order detail
        const [orderData] = await connection.execute(`
          SELECT 
            vc_order.id as vc_order_id,
            vc_order.order_traveler_id,
            vc_orderdetail.id as vc_orderDetail_id,
            vc_order.number_order,
            vc_orderdetail.iccid,
            vc_orderdetail.lpa
          FROM 
            vc_order
          JOIN vc_orderdetail ON vc_order.id = vc_orderdetail.vc_order_id
          WHERE 
            vc_order.id = ?
        `, [vc_order_id]);
  
        // สร้าง QR code จากข้อมูล orderData
        const filePath = await generatedQRcode(orderData);
        console.log('QR Code generated at: ', filePath);
        if(filePath != 0){
            const SQL = `UPDATE order_traveler SET status_qrcode = ?, status_download = ?, path_vouher = ?, updated_at = NOW() WHERE order_traveler_id = ?`;
            await connection.query(SQL, [2, 1, filePath, orderData[0].order_traveler_id]);
            console.log('Successfully Updated status');
         }
         return "Successfully";
      } else {
        console.log("iccid หรือ lpa ไม่ถูกต้อง");
      }
    }
  } catch (error) {
    console.error("Error occurred: ", error); // เพิ่มการแสดงข้อผิดพลาดเพื่อช่วย debug
    return false;
  }
}
  
async function main() {
    // connect DB 
    const connection = await createDatabaseConnection()
    try {
      const [rows] = await connection.execute(`SELECT order_traveler_id,order_id,status_qrcode FROM order_traveler WHERE status_qrcode = 1`);
        console.log('order_traveler:', rows);
      for(const item of rows){
        const [rows2] = await connection.execute(`SELECT id, orderId, order_traveler_id FROM vc_order WHERE order_traveler_id = ${item.order_traveler_id}`);
        console.log("vc_order: ",rows2)
        for(const item of rows2){
          // สร้าง HTTP header สำหรับ Basic Authentication
          username = 'japanallpass';
          password = '7OMfsItqcFV5nLX';
          customerId = 11201
          const authHeader = "Basic " + Buffer.from(`${username}:${password}`).toString("base64");
          /// ตัวอย่างการส่งข้อมูลโดยใช้ Axios พร้อม await เพื่อรอคำขอให้เสร็จสิ้น
          const response = await axios.get(
            `https://api-esim.vacay.asia/th/rest/V1/vacayapi/order/getDetail/customerId/${customerId}/orderId/${item.orderId}`,
            {
              headers: {
                Authorization: authHeader,
                "Content-Type": "application/json",
              },
            }
          );
          if (response && response.data) {
            console.log('response: ',response.data.data.esims.iccid)
            const detail = await orderDetail(item.id, response.data, connection)
            console.log('detail: ',detail)
          }
        }
      }
    } catch (error) {
        console.error('Error:', error);
    }finally {
        // ปิดการเชื่อมต่อเมื่อไม่ใช้งาน
        if (connection) {
            await connection.end();
        }
    }
};
main();