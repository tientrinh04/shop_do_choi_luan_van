from torchvision import models
from torchvision import transforms
from PIL import Image
import torch
import torch.nn.functional as F

# Load ResNet18 pretrained
model = models.resnet18(
    weights=models.ResNet18_Weights.DEFAULT
)

# Bỏ lớp phân loại
model.fc = torch.nn.Identity()

model.eval()

transform = transforms.Compose([
    transforms.Resize((224,224)),
    transforms.ToTensor(),
    transforms.Normalize(
        mean=[0.485,0.456,0.406],
        std=[0.229,0.224,0.225]
    )
])

def image_to_vector(image_path):

    image = Image.open(image_path).convert("RGB")

    image = transform(image)

    image = image.unsqueeze(0)

    with torch.no_grad():
        vector = model(image)

    vector = F.normalize(vector, p=2, dim=1)

    return vector.squeeze().tolist()