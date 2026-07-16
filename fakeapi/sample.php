<?php
// Sample API data generator
function getSampleData() {
    return [
        "user-profile" => json_encode([
            "id" => 1,
            "name" => "John Doe",
            "email" => "john.doe@example.com",
            "avatar" => "https://i.pravatar.cc/150?img=1",
            "role" => "developer",
            "created_at" => "2024-01-15T10:30:00Z"
        ], JSON_PRETTY_PRINT),
        
        "products" => json_encode([
            "products" => [
                [
                    "id" => 101,
                    "name" => "Laptop Pro",
                    "price" => 1299.99,
                    "category" => "Electronics",
                    "in_stock" => true,
                    "description" => "High-performance laptop for professionals"
                ],
                [
                    "id" => 102,
                    "name" => "Wireless Mouse",
                    "price" => 29.99,
                    "category" => "Accessories",
                    "in_stock" => true,
                    "description" => "Ergonomic wireless mouse with long battery life"
                ],
                [
                    "id" => 103,
                    "name" => "USB-C Hub",
                    "price" => 49.99,
                    "category" => "Accessories",
                    "in_stock" => false,
                    "description" => "7-in-1 USB-C hub with HDMI and SD card reader"
                ]
            ],
            "total" => 3,
            "page" => 1
        ], JSON_PRETTY_PRINT),
        
        "weather" => json_encode([
            "location" => "San Francisco, CA",
            "current" => [
                "temperature" => 72,
                "humidity" => 65,
                "condition" => "Partly Cloudy",
                "wind_speed" => 12
            ],
            "forecast" => [
                ["day" => "Monday", "high" => 75, "low" => 60, "condition" => "Sunny"],
                ["day" => "Tuesday", "high" => 73, "low" => 58, "condition" => "Partly Cloudy"],
                ["day" => "Wednesday", "high" => 70, "low" => 55, "condition" => "Rainy"]
            ]
        ], JSON_PRETTY_PRINT),
        
        "sample-text" => "This is a sample text response. You can store any text content, not just JSON!"
    ];
}
?>
