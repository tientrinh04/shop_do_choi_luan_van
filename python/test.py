from model import image_to_vector

vector = image_to_vector("../public/images/products/gau_front.jpg")

print(len(vector))
print(vector[:10])