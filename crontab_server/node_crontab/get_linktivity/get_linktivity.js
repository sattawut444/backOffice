const mysql = require('mysql2/promise');
const axios = require('axios');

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

        // const now = new Date();
        const createdAt = await get_datetimeNew();
        const updatedAt = await get_datetimeNew();

        let config = {
            method: 'post',
            maxBodyLength: Infinity,
            url: 'https://api.japanallpass.com/api/productlinktivity/search_list',
            headers: {}
        };

        const response = await axios.request(config);
        const { data } = response.data;


        // Extracting ids and plans
        const activities = data.activities.map(activity => ({ id: activity.id, title: activity.title }));       
        for (const activity of activities) {
            const id_api = activity.id;
            const title = activity.title;

            const [rows] = await connection.execute('SELECT * FROM `linktivity` WHERE `id_api` = ?', [id_api]);

            if (rows.length === 0) {
                await connection.execute(
                    'INSERT INTO linktivity (id_api, title, created_at, updated_at) VALUES (?, ?, ?, ?)',
                    [id_api, title, createdAt, updatedAt]
                );
                console.log(`Inserted id_api: ${id_api}, title: ${title}`);
            } else {
                await connection.execute(
                    'UPDATE linktivity SET title = ?, updated_at = ? WHERE id_api = ?',
                    [title, updatedAt, id_api]
                );
                console.log(`Updated id_api: ${id_api}, title: ${title}`);
            }
        }
    } catch (error) {
        console.error('Error in main function:', error);
    }
}

main();


