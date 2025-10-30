# 🛍️ IdeaSoft Assessment

Temel bir E-Ticaret altyapısını simüle eden, indirim stratejilerini merkezi olarak yöneten RESTful API projesi. Strategy Pattern kullanılarak geliştirilmiş, esnek ve genişletilebilir bir indirim yönetim sistemi sunar.

## ✨ Özellikler

- 🎯 **Strategy Pattern** ile merkezi indirim yönetimi
- 🐳 **Docker Compose** ile tek komutta kurulum
- 📦 Laravel framework tabanlı modern mimari
- 🔄 Otomatik indirim hesaplama ve uygulama
- 🎁 Çoklu indirim kuralları desteği

---

## 🚀 Başlangıç

### 📋 Ön Gereksinimler

Projenin çalışması için bilgisayarınızda kurulu olması gerekenler:

- **Git**
- **Docker**
- **Docker Compose**

### ⚙️ Kurulum

**1. Projeyi Klonlama**

```bash
git clone https://github.com/umitkutuk/assesment.git
cd assesment
```

**2. Servisleri Ayağa Kaldırma**

```bash
docker compose up -d --build
```

Bu komut, uygulamanın Docker imajını oluşturacak ve tüm servisleri (uygulama + veritabanı) arka planda başlatacaktır.

**3. Veritabanı Hazırlığı**

```bash
docker compose exec app php artisan migrate:fresh --seed
```

Bu komut:
- Tüm veritabanı tablolarını oluşturur
- Başlangıç verilerini yükler (müşteriler, ürünler, kategoriler)

**✅ API artık hazır!** → `http://localhost:8080`

---

## 🔌 API Uç Noktaları

**Base URL:** `http://localhost:8080/api`

### 📋 Müşteri Listeleme

```http
GET /customers
```

**Query Parametreleri:**
- `page` - Sayfa numarası (varsayılan: 1)
- `perPage` - Sayfa başına kayıt (varsayılan: 10)

**Örnek İstek:**
```bash
curl "http://localhost:8080/api/customers?page=1&perPage=10"
```

**Örnek Yanıt:**
```json
{
    "data": [
        {
            "id": 1,
            "name": "Türker Jöntürk",
            "since": "2014-06-28",
            "revenue": "492.12"
        },
        {
            "id": 2,
            "name": "Kaptan Devopuz",
            "since": "2015-01-15",
            "revenue": "6,737.02"
        }
    ],
    "meta": {
        "current_page": 1,
        "per_page": 10,
        "total": 3
    }
}
```

### 🛒 Sipariş Oluşturma

```http
POST /orders
```

Toplam 1000TL ve üzerinde alışveriş yapan bir müşteri, siparişin tamamından %10 indirim kazanır.

**İstek Gövdesi:**
```json
{
    "customer_id": 2,
    "items": [
        {
            "product_id": 100,
            "quantity": 10
        }
    ]
}
```
**Response Gövdesi:**
```json
{
    "customer_id": 2,
    "total": 1207.5,
    "grand_total": 1062.6,
    "discounts_applied": [
        "ORDER_TOTAL_10_PERCENT_DISCOUNT",
        "CATEGORY_1_20_PERCENT_DISCOUNT"
    ],
    "discount_total": 144.9,
    "updated_at": "2025-10-30T08:52:58.000000Z",
    "created_at": "2025-10-30T08:52:58.000000Z",
    "id": 21,
    "customer": {
        "id": 2,
        "name": "Kaptan Devopuz",
        "since": "2015-01-15",
        "revenue": 6737.02,
        "created_at": "2025-10-22T13:00:22.000000Z",
        "updated_at": "2025-10-30T08:08:50.000000Z"
    },
    "items": [
        {
            "product_id": 100,
            "quantity": 10,
            "unit_price": "120.75",
            "subtotal": 1207.5,
            "order_id": 21,
            "updated_at": "2025-10-30T08:52:58.000000Z",
            "created_at": "2025-10-30T08:52:58.000000Z",
            "id": 21
        }
    ]
}
```

2 ID'li kategoriye ait bir üründen 6 adet satın alındığında, bir tanesi ücretsiz olarak verilir.

**İstek Gövdesi:**
```json
{
    "customer_id": 3,
    "items": [
        {
            "product_id": 102,
            "quantity": 12
        }
    ]
}
```
**Response Gövdesi:**
```json
{
    "customer_id": 3,
    "total": 135.36,
    "grand_total": 112.80000000000001,
    "discounts_applied": [
        "CATEGORY_2_BUY_6_GET_1_FREE_PER_ITEM"
    ],
    "discount_total": 22.56,
    "updated_at": "2025-10-30T08:53:07.000000Z",
    "created_at": "2025-10-30T08:53:07.000000Z",
    "id": 22,
    "customer": {
        "id": 3,
        "name": "İsa Sonuyumaz",
        "since": "2016-02-11",
        "revenue": 2561.1400000000003,
        "created_at": "2025-10-22T13:00:22.000000Z",
        "updated_at": "2025-10-30T08:49:11.000000Z"
    },
    "items": [
        {
            "product_id": 102,
            "quantity": 12,
            "unit_price": "11.28",
            "subtotal": 135.35999999999999,
            "order_id": 22,
            "updated_at": "2025-10-30T08:53:07.000000Z",
            "created_at": "2025-10-30T08:53:07.000000Z",
            "id": 22
        }
    ]
}
```

1 ID'li kategoriden iki veya daha fazla ürün satın alındığında, en ucuz ürüne %20 indirim yapılır.

**İstek Gövdesi:**
```json
{
    "customer_id": 3,
    "items": [
        {
            "product_id": 100,
            "quantity": 3
        }
    ]
}
```
**Response Gövdesi:**
```json
{
    "customer_id": 3,
    "total": 362.25,
    "grand_total": 338.1,
    "discounts_applied": [
        "CATEGORY_1_20_PERCENT_DISCOUNT"
    ],
    "discount_total": 24.15,
    "updated_at": "2025-10-30T08:53:13.000000Z",
    "created_at": "2025-10-30T08:53:13.000000Z",
    "id": 23,
    "customer": {
        "id": 3,
        "name": "İsa Sonuyumaz",
        "since": "2016-02-11",
        "revenue": 2899.24,
        "created_at": "2025-10-22T13:00:22.000000Z",
        "updated_at": "2025-10-30T08:53:07.000000Z"
    },
    "items": [
        {
            "product_id": 100,
            "quantity": 3,
            "unit_price": "120.75",
            "subtotal": 362.25,
            "order_id": 23,
            "updated_at": "2025-10-30T08:53:13.000000Z",
            "created_at": "2025-10-30T08:53:13.000000Z",
            "id": 23
        }
    ]
}
```

---
