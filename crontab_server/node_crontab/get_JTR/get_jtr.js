const mysql = require('mysql2/promise');
const axios = require('axios');
const xml2js = require('xml2js');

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
        throw error; // Rethrow the error for further handling
    }
}

async function fetchData(id) {
    let config = {
        method: 'post',
        maxBodyLength: Infinity,
        url: `http://overseas.jtrchina.com/api/list.jsp?custId=6697211&apikey=180378FDA253AFD140D2C8B92AA7BE59&pageNum=100&pageNo=${id}`,
        headers: {}
    };

    try {
        const response = await axios.request(config);
        return response.data; // Return the fetched data
    } catch (error) {
        console.error('Error fetching data:', error);
        throw error; // Rethrow the error for further handling
    }
}

async function parseXml(xml) {
    try {
        const parser = new xml2js.Parser({ explicitArray: false, trim: true });
        const result = await parser.parseStringPromise(xml);
        const products = result.result?.products?.product;

        if (!products) {
            throw new Error('No products found in the XML data');
        }

        // Ensure products is always an array
        const productArray = Array.isArray(products) ? products : [products];

        // Extract productNo and productName
        const extractedProducts = productArray.map(product => ({
            productNo: product.productNo,
            productName: product.productName
        }));

        return extractedProducts;
    } catch (error) {
        console.error('Error parsing XML:', error);
        throw error; // Rethrow the error for further handling
    }
}

async function storeProducts(connection, products) {
    try {
        const createdAt = await get_datetimeNew();
        const updatedAt = await get_datetimeNew(); // Same value for created_at and updated_at initially

        for (const product of products) {
            const { productNo, productName } = product;
            const [rows] = await connection.execute('SELECT * FROM `jtr` WHERE product_no = ?', [productNo]);
            if (rows.length === 0) {
                await connection.execute(
                    'INSERT INTO jtr (product_no, product_name, created_at, updated_at) VALUES (?, ?, ?, ?)',
                    [productNo, productName, createdAt, updatedAt]
                );
            }
        }
        console.log('Products stored in the database successfully!');
    } catch (error) {
        console.error('Error storing products:', error);
        throw error; // Rethrow the error for further handling
    }
}

async function get_datetimeNew() {
    const date = new Date();
    const bangkokOffset = 7 * 60; // Bangkok is UTC+7
    const localOffset = -date.getTimezoneOffset(); // Local offset in minutes (negative if ahead of UTC)

    // Calculate the new date and time in Bangkok time
    const bangkokTime = new Date(date.getTime() + (bangkokOffset - localOffset) * 60 * 1000);

    // Format the date and time in YYYY-MM-DD HH:MM:SS
    const year = bangkokTime.getFullYear();
    const month = String(bangkokTime.getMonth() + 1).padStart(2, '0');
    const day = String(bangkokTime.getDate()).padStart(2, '0');
    const hours = String(bangkokTime.getHours()).padStart(2, '0');
    const minutes = String(bangkokTime.getMinutes()).padStart(2, '0');
    const seconds = String(bangkokTime.getSeconds()).padStart(2, '0');

    const updatedAt = `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;

    return updatedAt;
}

async function main() {
    try {
        const connection = await createDatabaseConnection();

        const idArray = Array.from({ length: 46 }, (_, index) => index + 1);

        for (const id of idArray) {
            const xmlData = await fetchData(id);
            try {
                const products = await parseXml(xmlData);
                if (products.length > 0) {
                    await storeProducts(connection, products);
                }
            } catch (parseError) {
                console.error(`Error processing data for page ${id}:`, parseError.message);
            }
        }

        await connection.end(); // Close the database connection when done

    } catch (error) {
        console.error('Error in main function:', error);
    }
}

main();
