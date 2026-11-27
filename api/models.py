from pydantic import BaseModel, Field
from typing import List, Optional, Dict, Any

class BagMaterial(BaseModel):
    name: str
    color_hex: str
    finish: str = "Smooth Calfskin"
    roughness: float = 0.4
    metalness: float = 0.05

class ThreeDConfig(BaseModel):
    silhouette: str = "crescent"  # crescent, trapeze, baguette, cylinder, origami, custom
    model_type: str = "spatial_3d"  # spatial_3d, glb, procedural
    model_url: Optional[str] = None
    rotation_speed: float = 0.008
    camera_distance: float = 4.2
    base_color: str = "#1A1816"
    hardware: str = "Champagne Gold"  # Champagne Gold, Brushed Palladium, Matte Noir
    leather_texture: str = "box_calf"  # box_calf, saffiano, grain, croc
    depth_strength: float = 0.55
    remove_bg: bool = True
    albedo_map: Optional[str] = None
    depth_map: Optional[str] = None
    normal_map: Optional[str] = None
    dimensions_cm: Dict[str, float] = Field(default_factory=lambda: {"width": 26.0, "height": 18.0, "depth": 8.5})

class Product(BaseModel):
    id: str
    title: str
    subtitle: str
    brand: str = "GILLD"
    price: float
    currency: str = "USD"
    category: str  # Shoulder, Crossbody, Tote, Clutch, Weekender
    condition: str = "Pristine Atelier"  # Pristine Atelier, Excellent, Vintage
    status: str = "available"  # available, reserved, sold, draft
    description: str
    craftsmanship_notes: str
    origin: str = "Atelier Florence, Italy"
    image_url: str
    gallery: List[str] = Field(default_factory=list)
    materials: List[BagMaterial] = Field(default_factory=list)
    threed_config: ThreeDConfig = Field(default_factory=ThreeDConfig)
    seller_name: Optional[str] = "GILLD Archive"
    seller_type: str = "Curator"  # Curator, Private Collector, Consignor
    featured: bool = False
    views_count: int = 142
    created_at: str = "2026-11-20"

class ProductCreate(BaseModel):
    title: str
    subtitle: str = "Sculptural Leatherwork"
    brand: str = "GILLD"
    price: float
    category: str
    condition: str = "Pristine Atelier"
    status: str = "available"
    description: str
    craftsmanship_notes: str = "Hand-stitched perimeter with beeswax-treated linen thread. Solid cast brass hardware with satin hand finish."
    origin: str = "Atelier Florence, Italy"
    image_url: str = ""
    silhouette: str = "crescent"
    model_type: str = "spatial_3d"
    model_url: Optional[str] = None
    depth_strength: float = 0.55
    remove_bg: bool = True
    base_color: str = "#1A1816"
    hardware: str = "Champagne Gold"
    featured: bool = False

class ProductUpdate(BaseModel):
    title: Optional[str] = None
    subtitle: Optional[str] = None
    price: Optional[float] = None
    category: Optional[str] = None
    condition: Optional[str] = None
    status: Optional[str] = None
    description: Optional[str] = None
    craftsmanship_notes: Optional[str] = None
    origin: Optional[str] = None
    image_url: Optional[str] = None
    featured: Optional[bool] = None
    threed_config: Optional[ThreeDConfig] = None

class SellerSubmission(BaseModel):
    bag_title: str
    designer: str
    category: str
    silhouette: str = "crescent"
    estimated_price: float
    condition: str
    leather_type: str
    hardware: str
    seller_name: str
    seller_email: str
    seller_phone: Optional[str] = ""
    notes: Optional[str] = ""
    photos_count: int = 1


class AuthSignupRequest(BaseModel):
    email: str
    password: str
    full_name: str = ""


class AuthLoginRequest(BaseModel):
    email: str
    password: str


class OrderItem(BaseModel):
    id: str
    title: str
    price: float
    quantity: int = 1
    image_url: Optional[str] = ""
    material: Optional[str] = "Box Calfskin"
    hardware: Optional[str] = "Champagne Gold"


class OrderCreate(BaseModel):
    tx_ref: str
    flw_transaction_id: Optional[str] = ""
    user_id: Optional[str] = None
    customer_name: str
    customer_email: str
    customer_phone: Optional[str] = ""
    shipping_address: str
    city: str
    country: str
    currency: str = "USD"
    total_amount: float
    payment_status: str = "paid"
    payment_provider: str = "flutterwave_test"
    items: List[OrderItem] = Field(default_factory=list)
