    
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.chrome.options import Options

import time
import math

import mysql.connector
from datetime import datetime

options = Options()
options.add_argument('--headless')
options.add_argument('--no-sandbox')
options.add_argument('--disable-dev-shm-usage')

driver = webdriver.Chrome(options=options)

def config_db(float_number, status_check):

    db_config = {
        'host': '10.100.100.100',
        'user': 'nooxs',
        'password': '9042thas',
        'database': 'nooxs_new',
    }

    conn = mysql.connector.connect(**db_config)
    cursor = conn.cursor()
    current_datetime = datetime.now()
    update_query = "UPDATE currency SET price = %s, updated_at = %s, status = %s WHERE currency_id = 1"
    cursor.execute(update_query, (float_number, current_datetime, status_check))
    conn.commit()
    cursor.close()
    conn.close()

def get_currency_JPY():
    
    driver.get("https://www.bangkokbank.com/th-TH/Personal/Other-Services/View-Rates/Foreign-Exchange-Rates")

    time.sleep(1)
    getRate_str = driver.find_element(By.XPATH, "/html/body/div[1]/div[1]/div[2]/div/article/section/div[1]/div[2]/table/tbody/tr[6]/td[4]").text
    print(getRate_str)
    
    try:
        getRate = float(getRate_str.replace(',', ''))    
        
        if 0.00 <= getRate % 1 <= 0.49:
            getRate = float(int(getRate) + 1) + 0.50
        elif 0.50 <= getRate % 1 <= 0.99:
            getRate = math.ceil(getRate) + 1
        else:
            getRate = round(getRate, 4)
        
        float_number = getRate / 100.0
        status_check = "1"
        print(f"JPY : {float_number:.4f}")
        # float_number_str = "{:.4f}".format(float_number)
        # print(f"JPY : {float_number_str}")
        config_db(float_number, status_check)
    except ValueError:
        status_check = "0"
        config_db(float_number, status_check)
        print("ไม่สามารถแปลงข้อมูลเป็นตัวเลขได้")
    
get_currency_JPY()


