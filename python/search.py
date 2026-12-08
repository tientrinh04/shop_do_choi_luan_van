import os
import json
import sys
import pymysql
import numpy as np

from sklearn.metrics.pairwise import cosine_similarity
from model import image_to_vector

# ==========================
# Ảnh cần tìm
# ==========================
image_path = sys.argv[1]

query_vector = np.array(image_to_vector(image_path)).reshape(1, -1)

# ==========================
# Kết nối MySQL
# ==========================
conn = pymysql.connect(
    host="localhost",
    user="root",
    password="",
    database="shop_do_choi",
    charset="utf8mb4"
)

cursor = conn.cursor()

cursor.execute("""
SELECT SP_MA, HA_VECTOR
FROM HINHANHSANPHAM
WHERE HA_VECTOR IS NOT NULL
""")

rows = cursor.fetchall()

best_score = -1
best_product = None

for sp_ma, vector_json in rows:

    vector = np.array(json.loads(vector_json)).reshape(1, -1)

    score = cosine_similarity(query_vector, vector)[0][0]

    if score > best_score:
        best_score = score
        best_product = sp_ma

cursor.close()
conn.close()

# ==========================
# THRESHOLD
# ==========================
THRESHOLD = 0.80

if best_score >= THRESHOLD:
    print(best_product)
else:
    print("")