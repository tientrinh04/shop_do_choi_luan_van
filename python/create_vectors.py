# create_vector.py
import pymysql
import json
import os

from model import image_to_vector

# =============================
# KẾT NỐI MYSQL
# =============================

conn = pymysql.connect(
    host="localhost",
    user="root",
    password="",
    database="shop_do_choi",
    charset="utf8mb4"
)

cursor = conn.cursor()

# =============================
# LẤY DANH SÁCH ẢNH
# =============================

cursor.execute("""
SELECT HA_MA,
       HA_DUONGDAN
FROM HINHANHSANPHAM
""")

images = cursor.fetchall()

print("Tổng ảnh:", len(images))

for image in images:

    ha_ma = image[0]
    path = image[1]

    full_path = os.path.join(
        "..",
        "public",
        path
    )

    print("Đang xử lý:", full_path)

    if not os.path.exists(full_path):
        print("Không tìm thấy:", full_path)
        continue

    try:

        vector = image_to_vector(full_path)

        vector_json = json.dumps(vector)

        cursor.execute("""
            UPDATE HINHANHSANPHAM
            SET HA_VECTOR=%s
            WHERE HA_MA=%s
        """, (vector_json, ha_ma))

        print("✔", ha_ma)

    except Exception as e:

        print("Lỗi:", e)

conn.commit()

cursor.close()
conn.close()

print("Hoàn thành.")