const mysql = require('mysql2/promise');
const axios = require('axios');
const path = require('path'); // Ensure path is imported
const fs = require("fs");
const nodemailer = require("nodemailer");


const sendMessageNotification = async (order_id) => {
    try {
        const url = `https://api.japanallpass.com/api/order/noti_email_order`;
        const payload = {
            order_id: order_id
        };
        const response = await axios.post(url, payload);
        console.log("📩 Message sent successfully:", response.data);
    } catch (error) {
        console.error("❌ Error sending message:", error.response?.data || error.message);
    }
};

const sendMessageErrorNotification = async (number_order, topic, message) => {
    try {
        const url = `https://api.japanallpass.com/api/order/noti_error_order`;
        const payload = {
            number_order: number_order,
            topic: topic,
            message: message
        };
        const response = await axios.post(url, payload);
        console.log("📩 Message sent successfully:", response.data);
    } catch (error) {
        console.error("❌ Error sending message:", error.response?.data || error.message);
    }
};

async function createDatabaseConnection() {
    try {
        const connection = await mysql.createConnection({
            host: '192.168.100.100',
            // host: '10.100.100.100',
            user: 'nooxs',
            password: '9042thas',
            database: 'nooxs_new'
            // database: 'nooxs'
        });

        console.log('Connected to the database!');
        return connection;
    } catch (error) {
        console.error('Error connecting to the database:', error);
        throw error; // Rethrow the error for further handling
    }
}

let transporter = nodemailer.createTransport({
    host: "mail.jobbkk.com",
    port: 25,
    secure: false,
    auth: {
        user: "system@japanallpass.com",
        pass: "Njnosxs123!@#",
    },
});

async function getAddress(connection, order_id) {
    const [rows] = await connection.execute("SELECT * FROM `order` WHERE order_id = ?", [order_id]);
    const [district] = await connection.execute("SELECT * FROM `district` WHERE district_id = ?", [rows[0].district_id]);
    const [amphur] = await connection.execute("SELECT * FROM `amphur` WHERE amphur_id = ?", [rows[0].amphur_id]);
    const [province] = await connection.execute("SELECT * FROM `province` WHERE province_id = ?", [rows[0].province_id]);

    const address = `${rows[0].address} ${district[0].name} ${amphur[0].name} ${province[0].name} ${rows[0].postal_code}`;
    return address;
}

function modDri(numId) {
    const sub1 = numId % 16;
    const sub1Hex = sub1.toString(16).padStart(2, "0").toUpperCase();
    const sub2 = numId % 4096;
    const sub2Hex = sub2.toString(16).padStart(3, "0").toUpperCase();
    const sub3Hex = numId.toString(16).padStart(6, "0").toUpperCase();
    const structure = `${sub1Hex}/${sub2Hex}/${sub3Hex}`;
    return structure;
}

async function sendMailRequest(connection, order_id) {
    try {
        const [rows1] = await connection.execute("SELECT * FROM `order` WHERE order_id = ?", [order_id]);
        const [rows2] = await connection.execute("SELECT * FROM `order_traveler` JOIN products ON products.products_id = `order_traveler`.products_id WHERE order_id = ? AND products.source != ?", [order_id, "customize"]);
        const [rows3] = await connection.execute("SELECT * FROM `order_product` WHERE order_id = ?", [order_id]);

        if (rows1.length === 0) {
            throw new Error("Order not found");
        }

        if (rows1[0].status === 4 && rows1[0].status_mail === 0) {
            if(rows2 && rows2.length > 0){
            const invoiceNo = rows1[0].number_order;
            const created_at = new Date(rows1[0].created_at).toLocaleDateString(
                "th-TH",
                { year: "numeric", month: "2-digit", day: "2-digit" }
            );
            const name = `คุณ ${rows1[0].firstname} ${rows1[0].lastname}`;
            const no_jp = invoiceNo.substring(2);
            const address = await getAddress(connection, order_id);

            const numId = modDri(parseInt(no_jp, 10));
            let results = [];
            let statusEsim = 0;
            let startVoucher = 0;
            let pdfPath = "";

            for (const item of rows2) {
                if (item.type_nta != "Voucher") {
                    const [rows4] = await connection.execute("SELECT * FROM `products` WHERE products_id  = ?", [item.products_id]);
                    if (item.status_download == 1) {
                        if (item.type === 'sim') {
                            pdfPath = item.path_vouher;
                            results.push({ voucher: pdfPath });
                            statusEsim = 1;
                        } else {
                            pdfPath = item.path_vouher;
                            results.push({ voucher: pdfPath });
                            if (item.path_vouher2 != null) {
                                results.push({ voucher: item.path_vouher2 });
                            }
                            startVoucher = 1;
                        }
                    }
                }
            }

            let htmlContent = fs.readFileSync("e-ticket-mail.html", "utf8");

            let productHtml = [];
            // Ordwe Product -------------------
            for (const item of rows3) {
                const [rows4] = await connection.execute("SELECT * FROM `products` WHERE products_id = ?", [item.products_id]);
                const [rows5] = await connection.execute("SELECT * FROM `products_plans` WHERE products_plans_id = ?", [item.products_plans_id]);

                const [travelerType] = await connection.execute("SELECT type FROM `order_traveler` WHERE order_product_id = ? AND products_id = ?", [item.order_product_id, item.products_id]);

                const groupedTravelers = travelerType.reduce((acc, curr) => {
                    if (!acc[curr.type]) {
                        acc[curr.type] = { type: curr.type, count: 0 }; // สร้างกลุ่มใหม่
                    }
                    acc[curr.type].count += 1; // เพิ่มจำนวน
                    return acc;
                }, {});
                const result = Object.values(groupedTravelers);
                let sim = []
                let adult = []
                for (const i of result) {
                    if (i.type === 'sim') {
                        sim.push(`<p style="font-weight: bold; font-size: 16px; margin-bottom: 4px">${i.type? i.type : ""} จำนวน ${i.count} package</p>`)
                    } else if (i.type === 'date') {
                        adult.push(`<p style="font-weight: bold; font-size: 16px; margin-bottom: 4px">จำนวน ${i.count} คน</p>`)
                    } else {
                        adult.push(`<p style="font-weight: bold; font-size: 16px; margin-bottom: 4px">${i.type? i.type : ""} จำนวน ${i.count} คน</p>`)
                    }
                }

                const product_name = rows4[0]?.product_name || "";
                let day_plan
                if(rows4[0]?.source === "customize"){
                    const jsonObj = JSON.parse(rows5[0]?.json_data);
                    const day = Object.entries(jsonObj)
                    .map(([key, value]) => `${key}: ${value}`)
                    .join(" | ");
                    day_plan = day || "";
                }else{
                    day_plan = rows5[0]?.day || ""
                }
                const type_nta = rows4[0].type_form_linktivity;
                let title = "ขอนำส่งตั๋ว e - ticket ตามไฟล์แนบค่ะ"
                if (type_nta == 10) {
                    title = "ขอแจ้งรายละเอียดสินค้า Exchange voucher (ตั๋วกระดาษ) ค่ะ"
                }
                // ข้อมูลที่เป็น ESIM -----------------------------
                if (rows4[0].source == 'airalo' || rows4[0].source == 'vacay') {
                    let dataSIM = []
                    let detail = {}
                    if (rows4[0].source == 'airalo') {
                        const [rowDetail] = await connection.execute(`SELECT data,day,voice,text FROM arl_packages WHERE id = ?`, [rows4[0].id_api])
                        const Detail = {
                            data: rowDetail[0].data,
                            sms: rowDetail[0].text,
                            mins: rowDetail[0].voice,
                            days: rowDetail[0].day
                        }
                        const [rowData] = await connection.execute(
                            `SELECT
                        arl_order_esim.id,
                        arl_order_esim.iccid,
                        arl_order_esim.order_code,
                        arl_order_esim.codes,
                        arl_order_esim.qrcode_url,
                        arl_order_esim.created_at
                      FROM
                        order_traveler
                      JOIN
                        arl_order_esim ON order_traveler.order_traveler_id  = arl_order_esim.order_traveler_id
                      WHERE order_traveler.order_product_id = ?
                      `,
                            [item.order_product_id]
                        )
                        dataSIM.push(rowData[0])
                        detail = Detail
                    }
                    if (rows4[0].source == 'vacay') {
                        const [traveler] = await connection.execute(`SELECT order_traveler_id FROM order_traveler WHERE products_id = ? AND order_id = ?`, [rows4[0].products_id,order_id])
                        const [rowDetail] = await connection.execute(`SELECT totalGB, validity_date FROM vc_packages WHERE id = ?`, [rows4[0].id_api])
                        const Detail = {
                            data: `${rowDetail[0].totalGB} GB`,
                            sms: 0,
                            mins: 0,
                            days: rowDetail[0].validity_date
                        }
                        const [rowData] = await connection.execute(`
                      SELECT
                        vc_order.id,
                        vc_orderdetail.iccid,
                        vc_order.url as qrcode_url,
                        vc_order.created_at
                      FROM
                        vc_order
                      INNER JOIN vc_orderdetail ON vc_order.id = vc_orderdetail.vc_order_id
                      WHERE vc_order.order_traveler_id = ?`,
                            [traveler[0].order_traveler_id]
                        );
                        dataSIM.push(rowData[0])
                        detail = Detail
                    }

                    for (const data of dataSIM) {
                        if(data) {

                            const createdDay = new Date(data.created_at).toLocaleDateString('th-TH', { timeZone: 'Asia/Bangkok' })
                            productHtml.push(`
                                <p style="font-size: 16px; margin-bottom: 4px">
                                    <span style="color: #ff0000; font-weight: bold;"> JAPAN ALL PASS </span> ขอนำส่งสินค้า Package E-sim ตามไฟล์แนบค่ะ
                                </p>
                                <p style="font-weight: bold; font-size: 16px; margin-bottom: 4px">
                                    Packages Name : ${product_name}
                                </p>
                                <p style="font-size: 16px; margin-bottom: 4px">
                                    ผู้ซื้อ : <span style="font-size: 16px; margin-bottom: 4px">${name}</span>
                                </p>
                                <p style="font-size: 16px; margin-bottom: 4px">
                                    วันที่ซื้อ : <span style="font-size: 16px; margin-bottom: 4px">${createdDay}</span>
                                </p>
                                <p style="font-size: 16px; margin-bottom: 4px">
                                    ICCID : <span style="font-size: 16px; margin-bottom: 4px">${data.iccid}</span>
                                </p>
                                <ul style="font-size: 16px; margin-bottom: 4px">
                                  <li>Internet : <span style="font-size: 16px; margin-bottom: 4px">${detail.data}</span></li>
                                  <li>Call : <span style="font-size: 16px; margin-bottom: 4px">${detail.mins}</span></li>
                                  <li>Texts : <span style="font-size: 16px; margin-bottom: 4px">${detail.sms}</span></li>
                                  <li>Days : <span style="font-size: 16px; margin-bottom: 4px">${detail.days}</span></li>
                                </ul>
                                <p style="font-size: 16px; margin-bottom: 4px">
                                    Code ส่วนลด : <span style="font-size: 16px; margin-bottom: 4px">${data.codes ? data.codes : " "}</span>
                                </p>
                                <br>
                                <p style="font-size: 16px; margin-bottom: 4px">
                                    QRcode url : <a href="${data.qrcode_url}" style="font-size: 16px; margin-bottom: 4px">eSIM QR code Link</a>
                                </p>
                                <br>
                                ${sim.length > 0 ? sim.join("") + "<br>" : ""}
                                <p style="font-size: 16px; margin-bottom: 4px">
                                  <a style="color: #ab57ff; font-weight: bold;">คู่มือการใช้งาน ESIM</a> https://japanallpass.com/eSim/eSimTutorial
                                </p>
                                <div style="margin-bottom: 16px"></div>
                                <div class="horizontal-line"></div><br>`
                            );
                        }
                    }
                } else if(rows4[0].source == 'hotel_hokuto'){
                    const number_order = invoiceNo
                        let sql = `
                            SELECT
                                ho.*,
                                h.name AS hotel_name,
                                h.email AS hotel_mail,
                                o.Installment_payment
                            FROM hote_order ho
                            JOIN hotel h ON ho.hotel_id = h.id 
                            JOIN \`order\` o ON ho.order_id = o.order_id
                            WHERE ho.number_order = ?
                        `;
                    // const [rows] = await pool.query(sql, number_order);
                    const [rows] = await connection.execute(sql, [number_order])
                    let sql2 = `
                            SELECT
                                order_traveler_id
                            FROM order_traveler
                            WHERE order_id = ?
                        `;
                    const [rows2] = await connection.execute(sql2, [rows[0].order_id])
                    let price = rows2.length * 1000
                    if(rows[0].Installment_payment === 0){
                        for(const item of rows){
                            const checkInDate = new Date(item.check_in);
                            // const check_in = checkInDate.toISOString().split('T')[0];
                            const check_in = checkInDate.toLocaleDateString("th-TH");
                            const checkOutDate = new Date(item.check_out);
                            // const check_out = checkOutDate.toISOString().split('T')[0];
                            const check_out = checkOutDate.toLocaleDateString("th-TH");
                            const createdDate = new Date(item.created_at);
                            const created_at = createdDate.toISOString().split('T')[0];
                            productHtml.push(`
                              <p style="font-weight: bold; font-size: 16px; margin-bottom: 4px">
                              ขอขอบพระคุณที่ทำการชำระเงินกับทางเราเรียบร้อยแล้ว
                              </p>
                              <p style="font-weight: bold; font-size: 16px; margin-bottom: 4px">
                                ${item.category} name: ${item.hotel_name}
                              </p>
                              <p style="font-weight: bold; font-size: 16px; margin-bottom: 4px">
                                หมายเลขห้อง ${item.room_code}
                              </p>
                              <p style="font-size: 16px; margin-bottom: 4px">
                                จองโดย : <span style="font-size: 16px; margin-bottom: 4px">${item.customer_name}</span>
                              </p>
                              <p style="font-size: 16px; margin-bottom: 4px">
                                วันที่ Check in : <span style="font-size: 16px; margin-bottom: 4px">${check_in}</span>
                              </p>
                              <p style="font-size: 16px; margin-bottom: 4px">
                                วันที่ Check out : <span style="font-size: 16px; margin-bottom: 4px">${check_out}</span>
                              </p>
                              <p style="font-size: 16px; margin-bottom: 4px">
                                จองวันที่ : <span style="font-size: 16px; margin-bottom: 4px">${created_at} </span>
                              </p><br>
                              <p style="font-weight: bold; font-size: 16px; margin-bottom: 4px">สถานะการจอง : การจองสำเร็จ</p>
                              <p style="font-weight: bold; font-size: 16px; margin-bottom: 4px">ผู้เข้าพักจำนวน : ${item.guests} คน</p>
                              <br>
                            `)
                        }
                    }else{
                        productHtml.push(`
                            <p style="font-weight: bold; font-size: 16px; margin-bottom: 4px">
                                ขอขอบคุณ ${rows[0].customer_name} ได้ทำการชำระเงินส่วนหนึ่งของคำสั่งซื้อหมายเลข ${number_order} : <span style="font-weight: normal;">${number_order}</span>
                            </p>
                            <p style="font-size: 16px; margin-bottom: 4px">
                                โดยท่านได้ชำระไปแล้ว  : <span style="font-size: 16px; margin-bottom: 4px">${price}</span> ของยอดรวมทั้งหมด
                            </p>
                            <p style="font-size: 16px; margin-bottom: 4px">
                                เพื่อให้การดำเนินการสั่งซื้อของท่านเสร็จสมบูรณ์ ระบบจะส่งอีเมลฉบับถัดไปเพื่อขอให้ท่านทำการชำระเงินส่วนที่เหลืออีกครั้ง
                            </p>
                        `)
                    }
                } else if(rows4[0].source == 'attraction'){
                    const number_order = invoiceNo
                        let sql = `
                            SELECT
                                *
                            FROM \`order\`
                            WHERE number_order = ?
                        `;
                    // const [rows] = await pool.query(sql, number_order);
                    const [rows] = await connection.execute(sql, [number_order])
                    let sql2 = `
                            SELECT
                                order_traveler_id
                            FROM order_traveler
                            WHERE order_id = ?
                        `;
                    const [rows2] = await connection.execute(sql2, [rows[0].order_id])
                    if(rows[0].Installment_payment === 0){
                        for(const item of rows2){
                            let sql3 = `
                                SELECT
                                    a.attraction_name
                                FROM order_attraction_list oal
                                JOIN attraction a ON oal.attraction_id = a.attraction_id
                                WHERE oal.order_traveler_id = ?
                            `;
                            const [rows3] = await connection.execute(sql3, [item.order_traveler_id]);
                            const createdDate = new Date(rows[0].created_at);
                            const created_at = createdDate.toISOString().split('T')[0];
                            productHtml.push(`
                              <p style="font-weight: bold; font-size: 16px; margin-bottom: 4px">
                               ${rows3[0].attraction_name}
                              </p>
                              <p style="font-size: 16px; margin-bottom: 4px">
                                จองโดย : <span style="font-size: 16px; margin-bottom: 4px">${rows[0].firstname} ${rows[0].lastname}</span>
                              </p>
                              <p style="font-size: 16px; margin-bottom: 4px">
                                จองวันที่ : <span style="font-size: 16px; margin-bottom: 4px">${created_at} </span>
                              </p><br>
                              <br>
                            `)
                        }
                    }
                }else{ // ข้อมูลที่เป็น ตั๋ว------------------------------------------
                    productHtml.push(`
                    <p style="font-size: 16px; margin-bottom: 16px;">
                      <span style="color: #ff0000; font-weight: bold;">JAPAN ALL PASS</span> ${title}
                    </p>
                    <p style="font-weight: bold; font-size: 16px; margin-bottom: 16px;">
                      บัตร ${product_name}
                    </p>
                    <p style="font-size: 16px; margin-bottom: 16px;">
                      จองโดย : <span style="font-size: 16px; margin-bottom: 4px">${name}</span>
                    </p>
                    <p style="font-size: 16px; margin-bottom: 16px;">
                      ${rows4[0]?.source !== "customize" ? "อายุการใช้งาน (Plan)" : "ประเภท"} : <span style="font-size: 16px; margin-bottom: 4px">${day_plan}</span>
                    </p>
                    <p style="font-size: 16px; margin-bottom: 16px;">
                      จองวันที่ : <span style="font-size: 16px; margin-bottom: 4px">${created_at}</span>
                    </p>
                    <div style="font-weight: bold; font-size: 16px; margin-bottom: 4px">
                    ${adult.length > 0 ? adult.join("") + "<br>" : ""}
                    </div>
                    <div class="horizontal-line"></div>
                  `);
                }
            }
            // จัดข้อมูลส่ง เมล
            let voucher_text = "";
            if (rows1[0].status_voucher == 1) {
                voucher_text = "** หมายเหตุ : สำหรับตั๋ว Exchange voucher (ตั๋วกระดาษ) ทางเราจะทำการจัดส่งให้กับคุณลูกค้าภายใน 3 วันทำการหลังจากชำระเงินเรียบร้อยแล้ว (ไม่นับรวมวันหยุดเสาร์ - อาทิตย์ และวันหยุดนักขัตฤกษ์) โดยทำการจัดส่ทางไปรษณีย์แบบด่วน (EMS) และจะทำการแจ้ง tracking no. ให้ทางอีเมล์อีกครั้งค่ะ **"
            }

            // สินค้าที่ส่งภายหลัง(Limon | Custom)
            const products_sent_later = await connection.execute(`
                SELECT DISTINCT(products.product_name)
                FROM order_traveler
                JOIN \`order\` ON order_traveler.order_id = \`order\`.order_id
                JOIN products ON order_traveler.products_id = products.products_id
                WHERE \`order\`.number_order = ? AND products.source = 'customize'
              `, [invoiceNo]);

              let products_sent_later_html = '';
              if(products_sent_later[0].length > 0) {
                products_sent_later_html = `
                  <p style="font-weight: bold; font-size: 16px; margin-bottom: 4px">สินค้าอื่นๆที่ส่งภายหลัง</p>
                   <ul style="list-style-type: circle; padding-left: 20px; margin: 0;">
                      ${products_sent_later[0].map(item => `<li>${item.product_name}</li>`).join('')}
                   </ul>
                `;
              } else {
                products_sent_later_html = ``;
              }

            // Replace placeholders with actual values
            htmlContent = htmlContent
                .replace("{invoiceNo}", invoiceNo)
                .replace("{product}", productHtml.join(''))
                .replace("{voucher_text}", rows1[0].status_voucher === 1 ? "** หมายเหตุ : สำหรับตั๋ว Exchange voucher (ตั๋วกระดาษ) ทางเราจะทำการจัดส่งให้กับคุณลูกค้าภายใน 3 วันทำการหลังจากชำระเงินเรียบร้อยแล้ว (ไม่นับรวมวันหยุดเสาร์ - อาทิตย์ และวันหยุดนักขัตฤกษ์) โดยทำการจัดส่ทางไปรษณีย์แบบด่วน (EMS) และจะทำการแจ้ง tracking no. ให้ทางอีเมล์อีกครั้งค่ะ **" : "")
                .replace("{products_sent_later}", products_sent_later_html);

            let mailOptions = {
                from: "JAPAN ALL PASS <system@japanallpass.com>",
                to: rows1[0].email,
                subject: "Voucher Attachments",
                html: htmlContent,
                attachments: results.map(result => ({
                    filename: path.basename(result.voucher),
                    path: result.voucher,
                })),
            };

            let mailOptions2 = {
                from: "JAPAN ALL PASS <system@japanallpass.com>",
                to: 'info_report@japanallpass.com',
                subject: "Voucher Attachments",
                html: htmlContent,
                attachments: results.map(result => ({
                    filename: path.basename(result.voucher),
                    path: result.voucher,
                })),
            };

            return await new Promise((resolve, reject) => {
                transporter.sendMail(mailOptions, async function (error, info) {
                    if (error) {
                        console.log(error);
                        reject(new Error(`Failed to send mail: ${error.message}`));
                    } else {
                        await connection.execute(
                            "UPDATE `order` SET `status_mail` = 1 WHERE `order_id` = ?",
                            [order_id]
                        );
                        console.log("Email sent: " + info.response);
                        resolve({ status: "success", message: `Mail sent for order ID: ${order_id}` });
                    }
                });

                transporter.sendMail(mailOptions2, async function (error, info) {
                    if (error) {
                        console.log(error);
                        reject(new Error(`Failed to send mail: ${error.message}`));
                    } else {
                        await connection.execute(
                            "UPDATE `order` SET `status_mail` = 1 WHERE `order_id` = ?",
                            [order_id]
                        );
                        console.log("Email sent: " + info.response);
                        resolve({ status: "success", message: `Mail sent for order ID: ${order_id}` });
                    }
                });
            });
            }else{
                await connection.execute(
                    "UPDATE `order` SET `status_mail` = 1 WHERE `order_id` = ?",
                    [order_id]
                );
                resolve({ status: "success", message: `Due to Mail order ID: ${order_id}, including all customize products, mail has not sent` });
            }
        } else {
            return { status: "failed", message: "Order mail status is not " };
        }
    } catch (error) {
        throw new Error(`Failed to send mail for order ID ${order_id}: ${error.message}`);
    }
}

async function main() {
    const connection = await createDatabaseConnection();

    try {
        const [rows] = await connection.execute('SELECT * FROM `order` WHERE `status` = 4 AND `status_mail` = 0');
        // const [rows] = await connection.execute('SELECT * FROM `order` WHERE `order_id` = 1360');
        for (const row of rows) {
            try {
                const mailResponse = await sendMailRequest(connection, row.order_id);
                // console.log('mailResponse',mailResponse)
                await sendMessageNotification(row.order_id);
                console.log(`Mail sent for order ID ${row.order_id}:`, mailResponse.message);
            } catch (error) {
                await sendMessageErrorNotification(row.number_order, "เกิดข้อผิดพลาดในการส่ง Email", error.message);
                console.error(`Failed to send mail for order ID ${row.order_id}:`, error.message);
            }
        }
    } catch (error) {
        console.error('Error during database operation:', error);
    } finally {
        await connection.end();
        console.log('Database connection closed.');
    }
}

main().catch(error => {
    console.error('Unexpected error:', error);
});
