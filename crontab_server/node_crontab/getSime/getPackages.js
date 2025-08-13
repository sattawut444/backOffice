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
      });
  
      console.log('Connected to the database!');
      return connection;
    } catch (error) {
      console.error('Error connecting to the database:', error);
      throw error; // โยนข้อผิดพลาดเพื่อให้ฟังก์ชันที่เรียกใช้งานจัดการต่อ
    }
}

// ดึงข้อมูลจาก API -----------------------------
async function fetchAllPages(page,token, results = []) {
    try {
        const response = await axios.get(`https://partners-api.airalo.com/v2/packages?page=${page}`, {
            headers: { 'Authorization': `Bearer ${token}` }
        });
        const data = response.data.data;
        results.push(...data);
        console.log(`Response from page ${page}`);
        console.log('Total items fetched:', results.length);
        return results;
    } catch (error) {
        console.error('Error fetching data:', error);
        throw error;
    }
}

async function insertDB ( connection,ProductID,Operator) {
    try {
        // INSERT data to the database
        const SQLarlOperators = 'INSERT INTO arl_operators (api_id, arl_product_type_id, style, gradient_start, gradient_end, type, is_prepaid, title, esim_type, warning, apn_type, apn_value, is_roaming, info, image, plan_type, activation_policy, is_kyc_verify, rechargeability, other_info, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';
        const SQLarlCoverages = 'INSERT INTO arl_coverages ( arl_operators_id, name, create_at ) VALUES (?, ?, ?)';
        const SQLarlNetworks = 'INSERT INTO arl_networks ( arl_coverages_id, name, types, create_at ) VALUES (?,?,?,?)'
        const SQLarlApn = 'INSERT INTO arl_apn ( arl_operators_id, ios_apn_type, ios_apn_value, android_apn_type, android_apn_value, create_at ) VALUES (?,?,?,?,?,?)'
        const SQLarlPackages = 'INSERT INTO arl_packages ( arl_operators_id, pk_id, type, price, amount, day, is_unlimited, title, data, short_info, qr_installation, manual_installation, voice, text, net_price, create_at ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';
        const SQLarlCountries = 'INSERT INTO arl_countries ( arl_operators_id, country_code, title, image, create_at ) VALUES (?,?,?,?,?)'
        if(Operator){
            const Operators = Operator
            const DataOperators = await connection.query(SQLarlOperators, [Operators.id, ProductID, Operators.style, Operators.gradient_start, Operators.gradient_end, Operators.type, Operators.is_prepaid, Operators.title, Operators.esim_type, Operators.warning, Operators.apn_type, Operators.apn_value, Operators.is_roaming, Operators.info.join(', '), Operators.image.url, Operators.plan_type, Operators.activation_policy, Operators.is_kyc_verify, Operators.rechargeability, Operators.other_info, new Date()])
            
            if(DataOperators){
                // arl_coverages
                const CoveragesAPI = Operators.coverages
                for(b = 0; b < CoveragesAPI.length; b++){
                    const Coverages = CoveragesAPI[b]
                    const DataCoverages = await connection.query(SQLarlCoverages, [DataOperators[0].insertId, Coverages.name, new Date()]); 
                    
                    if(DataCoverages){
                        // arl_networks
                        const NetworksAPI = Coverages.networks
                        for(c = 0; c < NetworksAPI.length; c++){
                            const Networks = NetworksAPI[c]
                            const DataNetworks = await connection.query(SQLarlNetworks, [DataCoverages[0].insertId, Networks.name, Networks.types.join(', '), new Date()])
                        }
                    }
                }
                // arl_apn
                const Apn = Operators.apn
                const DataApn = await connection.query(SQLarlApn, [DataOperators[0].insertId, Apn.ios.apn_type, Apn.ios.apn_value, Apn.android.apn_type, Apn.android.apn_value, new Date() ]);
                
                // arl_packages
                const PackagesAPI = Operators.packages
                for(d = 0; d < PackagesAPI.length; d++ ){
                    const Packages = PackagesAPI[d]
                    const DataPackages = await connection.query(SQLarlPackages, [DataOperators[0].insertId, Packages.id, Packages.type, Packages.price, Packages.amount, Packages.day, Packages.is_unlimited, Packages.title, Packages.data, Packages.short_info, Packages.qr_installation, Packages.manual_installation, Packages.voice, Packages.text, Packages.net_price, new Date()]);
                }
                // arl_countries
                const CountriesAPI = Operators.countries
                for(e = 0; e < CountriesAPI.length; e++){
                    const Countries = CountriesAPI[e]
                    const DataCoverages = await connection.query(SQLarlCountries, [DataOperators[0].insertId, Countries.country_code, Countries.title, Countries.image.url, new Date()]);
                }
            }
        }
    } catch (error) {
        console.error('Error Insert Data: ', err);
    }
}
async function checkPackages ( DB, API) {
    // name ทั้งหมดใน DB
    const packagesDB = DB.map(row => ({
        id: row.pk_id
    }));
    // name ทั้งหมดใน API
    const packagesAPI = API.map(row => ({
        id: row.id,
        type: row.type,
        price: row.price,
        amount: row.amount,
        day: row.day,
        is_unlimited: row.is_unlimited,
        title: row.title,
        data: row.data,
        short_info: row.short_info,
        qr_installation: row.qr_installation,
        manual_installation: row.manual_installation,
        voice: row.voice,
        text: row.text,
        net_price: row.net_price
    }));
    const ToSelect = packagesAPI.filter(apiItem => packagesDB.some(dbItem => dbItem.id === apiItem.id));
    const ToAdd = packagesAPI.filter(apiItem => !packagesDB.some(dbItem => dbItem.id === apiItem.id));
    const ToDelete = packagesDB.filter(apiItem => !packagesAPI.some(dbItem => dbItem.id === apiItem.id));
    return { ToSelect, ToAdd, ToDelete };
}
async function checkCountries ( DB, API) {
    // Data DB
    const countriesDB = DB.map(row => ({
        country_code: row.country_code
    }));
    // Data API
    const countriesAPI = API.map(row => ({
        country_code: row.country_code,
        title: row.title,
        image: row.image.url
    }));
    const ToSelect = countriesAPI.filter(apiItem => countriesDB.some(dbItem => dbItem.country_code === apiItem.country_code));
    const ToAdd = countriesAPI.filter(apiItem => !countriesDB.some(dbItem => dbItem.country_code === apiItem.country_code));
    const ToDelete = countriesDB.filter(apiItem => !countriesAPI.some(dbItem => dbItem.country_code === apiItem.country_code));
    return { ToSelect, ToAdd, ToDelete };
}
async function check(DB, API) {
    // Data DB
    const dataDB = DB.map(row => ({id: row.id, name: row.name, networks: row.networks}));
    // Data API
    const dataAPI = API.map(row => ({pkID: row.id, name: row.name, types: row.types, networks: row.networks}));
    const ToSelect = dataAPI.filter(apiItem => dataDB.some(dbItem => dbItem.name === apiItem.name));
    const ToAdd = dataAPI.filter(apiItem => !dataDB.some(dbItem => dbItem.name === apiItem.name));
    const ToDelete = dataDB.filter(apiItem => !dataAPI.some(dbItem => dbItem.name === apiItem.name));
    return { ToSelect, ToAdd, ToDelete };
}

// การเรียกใช้ฟังก์ชันเชื่อมต่อฐานข้อมูลในส่วนต่าง ๆ ของโปรแกรม
async function main() {
    const connection = await createDatabaseConnection()
     //  ข้อมูลที่ได้จาก API PK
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
        let page = 1;
        let hasMorePages = true;
        while (hasMorePages) {
            const data = await fetchAllPages(page,token,[]);
            if(data.length > 0) {
                page++;
                for (const Product of data) {
                    const [rows] = await connection.execute('SELECT id FROM arl_product_type WHERE slug = ?', [Product.slug]);
                    let ProductID = 0
                    if(rows.length > 0){
                    // Update arl_product_type ----------------------------------------
                        console.log('Product: ',rows)
                        console.log('page: ',page)
                        ProductID = rows[0].id
                        await connection.execute(
                            'UPDATE arl_product_type SET slug = ?, country_code = ?, title = ?, image = ?, update_at = ?  WHERE id = ?',
                            [Product.slug, Product.country_code, Product.title, Product.image.url, new Date(), ProductID]
                        );
                        console.log('Successfully Updated Product');
                    }else{
                        const SQLarlProductType = 'INSERT INTO arl_product_type ( slug, country_code, title, image, create_at ) VALUES (?, ?, ?, ?, ?)';
                        const DataProduct = await connection.query(SQLarlProductType, [Product.slug, Product.country_code, Product.title, Product.image.url, new Date()]);
                        ProductID = DataProduct[0].insertId
                        console.log('Successfully Insert Product');
                    }
                    // Update arl_operators -------------------------------------------
                        for (const Operator of Product.operators) {
                            const [rows1] = await connection.execute(`SELECT id FROM arl_operators WHERE arl_product_type_id = ${ProductID} AND api_id = '${Operator.id}'`);
                        
                                if(rows1.length > 0){
                                    try {
                                        const SQLOperators = `UPDATE arl_operators SET style = ?, gradient_start = ?, gradient_end = ?, type = ?, is_prepaid = ?, title = ?, esim_type = ?, warning = ?, apn_type = ?, apn_value = ?, is_roaming = ?, info = ?, image = ?, plan_type = ?, activation_policy = ?, is_kyc_verify = ?, rechargeability = ?, other_info = ?, updated_at = ?  WHERE id = ?`;
                                        const arlOperators = await connection.query(SQLOperators, [Operator.style,Operator.gradient_start, Operator.gradient_end, Operator.type, Operator.is_prepaid, Operator.title, Operator.esim_type, Operator.warning, Operator.apn_type, Operator.apn_value, Operator.is_roaming, Operator.info.join(', '), Operator.image.url, Operator.plan_type, Operator.activation_policy, Operator.is_kyc_verify, Operator.rechargeability, Operator.other_info, new Date(), rows1[0].id]);
                                        console.log('Successfully Updated Operators');

                                    // Update arl_coverages -------------------------------------------
                                    const [rows2, fields] = await connection.execute(`SELECT id, name FROM arl_coverages WHERE arl_operators_id = ${rows1[0].id}`);
                                    const DB = rows2
                                    const API = Operator.coverages
                                    // ตรวจสอบข้อมูล
                                    const { ToSelect, ToAdd, ToDelete } = await check(DB, API);
                                    // Select Data -----
                                    if(ToSelect.length > 0){
                                        for (const items of ToSelect) {
                                            // Update Coverages
                                            const [rows2] = await connection.execute(`SELECT id FROM arl_coverages WHERE arl_operators_id = ${rows1[0].id} AND name = '${items.name}'`);
                                            const sql = `UPDATE arl_coverages SET name = ?, update_at = ? WHERE arl_operators_id = ? AND name = ?`;
                                            await connection.query(sql, [items.name, new Date(), rows1[0].id, items.name])
                                            console.log('Successfully Updated Coverages');
                                            // Update Networks
                                            const [rows3] = await connection.execute(`SELECT id,name FROM arl_networks WHERE arl_coverages_id = ${rows2[0].id}`);
                                            const DB1 = rows3
                                            const API1 = items.networks
                                            const checkData = await check(DB1, API1);
                                            // Update
                                            if(checkData.ToSelect.length > 0){
                                                for (const items2 of checkData.ToSelect) {
                                                    const sql2 = `UPDATE arl_networks SET name = ?, types = ?, update_at = ? WHERE arl_coverages_id = ? AND name = ? `;
                                                    await connection.query(sql2, [items2.name, items2.types.join(', '), new Date(), rows2[0].id, items2.name])
                                                    console.log('Successfully Updated Networks');
                                                }
                                            }// ADD
                                            if(checkData.ToAdd.length > 0){
                                                for (const items2 of checkData.ToAdd) {
                                                    const SQLarlNetworks = 'INSERT INTO arl_networks ( arl_coverages_id, name, types, create_at ) VALUES (?,?,?,?)'
                                                    await connection.query(SQLarlNetworks, [rows2[0].id, items2.name, items2.types.join(', '), new Date()])
                                                    console.log('Successfully Inserted Networks'); 
                                                }  
                                            }// Delete
                                            if(checkData.ToDelete.length > 0){
                                                for (const items3 of checkData.ToDelete) {
                                                    const sql2 = 'DELETE FROM arl_networks WHERE id = ?';
                                                    const [result2] = await connection.execute(sql2, [items3.id]);
                                                    console.log(`Successfully Deleted ${result2.affectedRows} row for ${items3.id}`); 
                                                }
                                            }
                                        }
                                    }// Add Data -----
                                    if(ToAdd.length > 0){
                                        for (const items of ToAdd) {
                                            // Update Coverages
                                            const sql = 'INSERT INTO arl_coverages ( arl_operators_id, name, create_at ) VALUES (?, ?, ?)';
                                            const DataCoverages = await connection.query(sql, [rows1[0].id, items.name, new Date()]);
                                            console.log('Successfully Inserted Coverages');
                                            // Update arl_networks ----------------------------------------------
                                            if(DataCoverages.length > 0){
                                                // Networks
                                                const Networks = items.networks
                                                const SQLarlNetworks = 'INSERT INTO arl_networks ( arl_coverages_id, name, types, create_at ) VALUES (?,?,?,?)'
                                                for (const items of Networks) {
                                                    const DataNetworks = await connection.query(SQLarlNetworks, [DataCoverages[0].insertId, items.name, items.types.join(', '), new Date()])
                                                    console.log('Successfully Inserted Networks'); 
                                                }
                                            } 
                                        }
                                    }// Delete Data -----
                                    if(ToDelete.length > 0){
                                        // DELETE Coverages
                                        for (const items of ToDelete) {
                                            const sql = 'DELETE FROM arl_coverages WHERE id = ?';
                                            const [result] = await connection.execute(sql, [items.id]);
                                            console.log(`Successfully Deleted ${result.affectedRows} row for ${items.name}`);
                                            // DELETE Network
                                            const sql2 = 'DELETE FROM arl_networks WHERE arl_coverages_id = ?';
                                            const [result2] = await connection.execute(sql2, [items.id]);
                                            console.log(`Successfully Deleted ${result2.affectedRows} row for ${items.id}`); 
                                        }
                                    }
                                    // Update arl_apn -------------------------------------------
                                    const Apn = Operator.apn
                                    const [rowsAPN] = await connection.execute(`SELECT id FROM arl_apn WHERE arl_operators_id = ${rows1[0].id}`);
                                    if(rowsAPN.length > 0){
                                        const sql = `UPDATE arl_apn SET ios_apn_type = ?, ios_apn_value = ?, android_apn_type = ?, android_apn_value = ?, update_at = ? WHERE arl_operators_id = ?`;
                                        const update = await connection.query(sql, [ Apn.ios.apn_type, Apn.ios.apn_value, Apn.android.apn_type, Apn.android.apn_value, new Date(), rows1[0].id])
                                        console.log('Successfully Updated APN');
                                    }else{
                                        const SQLarlApn = 'INSERT INTO arl_apn ( arl_operators_id, ios_apn_type, ios_apn_value, android_apn_type, android_apn_value, create_at ) VALUES (?,?,?,?,?,?)'
                                        const DataApn = await connection.query(SQLarlApn, [rows1[0].id, Apn.ios.apn_type, Apn.ios.apn_value, Apn.android.apn_type, Apn.android.apn_value, new Date() ]);
                                        console.log('Successfully Insert APN');                                
                                    }
                                    // Update arl_packages -------------------------------------------
                                    const Packages = Operator.packages
                                    const [rowsPK] = await connection.execute(`SELECT pk_id FROM arl_packages WHERE arl_operators_id = ${rows1[0].id}`);
                                    const DB2 = rowsPK
                                    const API2 = Packages
                                    const checkData = await checkPackages(DB2, API2);

                                    // Update Packages
                                    if(checkData.ToSelect.length > 0){
                                        const sql4 = `UPDATE arl_packages SET type = ?, price = ?, amount = ?, day = ?, is_unlimited = ?, title = ?, data = ?, short_info = ?, qr_installation = ?, manual_installation = ?, voice = ?, text = ?, net_price = ?, update_at = ? WHERE pk_id = ?`;
                                        for (const items of checkData.ToSelect) {
                                            await connection.query(sql4, [items.type,items.price,items.amount,items.day,items.is_unlimited,items.title,items.data,items.short_info,items.qr_installation,items.manual_installation,items.voice,items.text,items.net_price,new Date(), items.id])
                                            console.log('Successfully Updated Packages');
                                        }
                                    }// Add Packages
                                    if(checkData.ToAdd.length > 0){
                                        const sql1 = 'INSERT INTO arl_packages ( arl_operators_id, pk_id, type, price, amount, day, is_unlimited, title, data, short_info, qr_installation, manual_installation, voice, text, net_price, create_at ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';
                                        for(const items of checkData.ToAdd){
                                            await connection.query(sql1, [rows1[0].id,items.id,items.type,items.price,items.amount,items.day,items.is_unlimited,items.title,items.data,items.short_info,items.qr_installation,items.manual_installation,items.voice,items.text,items.net_price,new Date()]);
                                            console.log('Successfully Inserted Packages');
                                        }
                                    }// Delete Packages
                                    if(checkData.ToDelete.length > 0){
                                        const sql1 = 'DELETE FROM arl_packages WHERE pk_id = ?';
                                        for(const items of checkData.ToDelete){
                                            const [result] = await connection.execute(sql1, [items.id]);
                                            console.log(`Successfully Deleted Packages: ${result.affectedRows} row for PK_id: ${items.id}`); 
                                        }
                                    }
                                    // Update arl_countries -------------------------------------------
                                    const Countries = Operator.countries
                                    const [rowsCT] = await connection.execute(`SELECT country_code FROM arl_countries WHERE arl_operators_id = ${rows1[0].id}`);
                                    const DB3 = rowsCT
                                    const API3 = Countries
                                    const checkData2 = await checkCountries(DB3, API3);
                                    // Update Countries
                                    if(checkData2.ToSelect.length > 0){
                                        const sql1 = `UPDATE arl_countries SET title = ?, image = ?, update_at = ? WHERE arl_operators_id = ? AND country_code = ?`;
                                        for(const items of checkData2.ToSelect){
                                            await connection.query(sql1, [items.title,items.image, new Date(), rows1[0].id, items.country_code])
                                            console.log('Successfully Updated Countries');
                                        }
                                    }// Add Countries
                                    if(checkData2.ToAdd.length > 0){
                                        const sql1 = 'INSERT INTO arl_countries ( arl_operators_id, country_code, title, image, create_at ) VALUES (?,?,?,?,?)';
                                        for(const items of checkData2.ToAdd){
                                            await connection.query(sql1, [rows1[0].id, items.country_code, items.title, items.image, new Date()]);
                                            console.log('Successfully Inserted data Countries');
                                        }
                                    }// Delete Countries
                                    if(checkData2.ToDelete.length > 0){
                                        const sql1 = 'DELETE FROM arl_countries WHERE arl_operators_id = ? AND country_code = ?';
                                        for(const items of checkData2.ToDelete){
                                            const [result] = await connection.execute(sql1, [rows1[0].id, items.country_code]);
                                            console.log(`Successfully Deleted Countries ${result.affectedRows} row for country_code: ${items.country_code}`); 
                                        }
                                    }
                                } catch (error) {
                                    console.log('Err:',err);
                                }
                            }else{
                                await insertDB(connection,ProductID,Operator)
                                console.log('Successfully Insert Data');
                            }
                    }
                }
            } else {
                hasMorePages = false;
            }
    }
    } catch (error) {
        console.error('Error:', error);
    } finally {
        // ปิดการเชื่อมต่อเมื่อไม่ใช้งาน
        if (connection) {
            await connection.end();
        }
    }
}
main();