<?php
/**
 * FreshMart Backend API
 * Handles: Contact form, Newsletter subscription, Cart checkout
 * 
 * Requirements: PHP 7.4+, PDO extension
 * Database: MySQL (configure credentials below)
 */

// -------- CONFIG --------
define('DB_HOST', 'localhost');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
define('DB_NAME', 'freshmart_db');
define('MAIL_TO', 'hello@freshmart.in');
define('SITE_URL', 'https://freshmart.in');

// -------- HEADERS --------
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// -------- DB CONNECTION --------
function getDB(): PDO {
    static $pdo = null;
    if (!$pdo) {
        try {
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER, DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $e) {
            sendError("Database connection failed", 500);
        }
    }
    return $pdo;
}

// -------- HELPERS --------
function sendSuccess(array $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode(['success' => true, ...$data]);
    exit();
}

function sendError(string $msg, int $code = 400): void {
    http_response_code($code);
    echo json_encode(['success' => false, 'message' => $msg]);
    exit();
}

function sanitize(string $str): string {
    return htmlspecialchars(strip_tags(trim($str)), ENT_QUOTES, 'UTF-8');
}

function validate(array $data, array $rules): array {
    $errors = [];
    foreach ($rules as $field => $rule) {
        if ($rule['required'] && empty($data[$field])) {
            $errors[] = "$field is required";
        }
        if (!empty($data[$field]) && isset($rule['max']) && strlen($data[$field]) > $rule['max']) {
            $errors[] = "$field is too long";
        }
        if (!empty($data[$field]) && isset($rule['email']) && !filter_var($data[$field], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "$field must be a valid email";
        }
    }
    return $errors;
}

// -------- ROUTER --------
$action = $_GET['action'] ?? $_POST['action'] ?? 'unknown';

switch ($action) {
    case 'contact':       handleContact(); break;
    case 'subscribe':     handleSubscribe(); break;
    case 'checkout':      handleCheckout(); break;
    case 'products':      handleGetProducts(); break;
    case 'setup':         handleSetup(); break;
    default:              sendError("Unknown action: $action", 404);
}

// ==============================
//  ACTION: Contact Form
// ==============================
function handleContact(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') sendError("POST required");

    $body = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    $errors = validate($body, [
        'name'    => ['required' => true, 'max' => 100],
        'email'   => ['required' => true, 'email' => true],
        'subject' => ['required' => true, 'max' => 200],
        'message' => ['required' => true, 'max' => 2000],
    ]);
    if ($errors) sendError(implode(', ', $errors));

    $name    = sanitize($body['name']);
    $email   = sanitize($body['email']);
    $subject = sanitize($body['subject']);
    $message = sanitize($body['message']);

    // Save to DB
    $pdo = getDB();
    $stmt = $pdo->prepare("
        INSERT INTO contact_messages (name, email, subject, message, created_at)
        VALUES (:name, :email, :subject, :message, NOW())
    ");
    $stmt->execute(compact('name', 'email', 'subject', 'message'));
    $messageId = $pdo->lastInsertId();

    // Send email
    $headers  = "From: $name <noreply@freshmart.in>\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    $emailBody = "
    <html><body style='font-family:sans-serif;color:#333'>
        <h2 style='color:#2d6a4f'>New Contact Message – FreshMart</h2>
        <table>
            <tr><td><strong>Name:</strong></td><td>$name</td></tr>
            <tr><td><strong>Email:</strong></td><td>$email</td></tr>
            <tr><td><strong>Subject:</strong></td><td>$subject</td></tr>
        </table>
        <p><strong>Message:</strong></p>
        <p>" . nl2br($message) . "</p>
        <hr>
        <small>Message ID: #$messageId | Sent from FreshMart Contact Form</small>
    </body></html>";

    mail(MAIL_TO, "Contact: $subject", $emailBody, $headers);

    // Auto-reply to user
    $replyHeaders  = "From: FreshMart <hello@freshmart.in>\r\n";
    $replyHeaders .= "Content-Type: text/html; charset=UTF-8\r\n";
    $replyBody = "
    <html><body style='font-family:sans-serif;color:#333'>
        <h2 style='color:#2d6a4f'>Thanks for reaching out, $name! 🌿</h2>
        <p>We've received your message and will get back to you within 24 hours.</p>
        <p><strong>Your message:</strong> $subject</p>
        <p>In the meantime, browse our fresh seasonal collection at <a href='" . SITE_URL . "'>FreshMart</a>.</p>
        <br>
        <p>Warm regards,<br><strong>The FreshMart Team</strong></p>
    </body></html>";

    mail($email, "We got your message! – FreshMart", $replyBody, $replyHeaders);

    sendSuccess(['message' => 'Message sent! We\'ll reply within 24 hours.', 'id' => $messageId]);
}

// ==============================
//  ACTION: Newsletter Subscribe
// ==============================
function handleSubscribe(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') sendError("POST required");

    $body = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    $errors = validate($body, [
        'email' => ['required' => true, 'email' => true],
    ]);
    if ($errors) sendError(implode(', ', $errors));

    $email = sanitize($body['email']);
    $pdo   = getDB();

    // Check if already subscribed
    $check = $pdo->prepare("SELECT id FROM newsletter_subscribers WHERE email = :email");
    $check->execute(['email' => $email]);
    if ($check->fetch()) sendError("This email is already subscribed!");

    // Generate coupon
    $coupon = 'FRESH20-' . strtoupper(substr(md5($email . time()), 0, 6));

    $stmt = $pdo->prepare("
        INSERT INTO newsletter_subscribers (email, coupon_code, subscribed_at)
        VALUES (:email, :coupon, NOW())
    ");
    $stmt->execute(['email' => $email, 'coupon' => $coupon]);

    // Send welcome email with coupon
    $headers  = "From: FreshMart <hello@freshmart.in>\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $emailBody = "
    <html><body style='font-family:sans-serif;background:#fefae0;padding:20px'>
        <div style='max-width:500px;margin:auto;background:#fff;border-radius:16px;overflow:hidden'>
            <div style='background:#2d6a4f;padding:2rem;text-align:center;color:white'>
                <h1 style='font-family:Georgia,serif;margin:0'>FreshMart</h1>
                <p>Farm Fresh · Delivered Daily</p>
            </div>
            <div style='padding:2rem;text-align:center'>
                <h2>Welcome to the FreshMart family! 🌿</h2>
                <p>Here's your exclusive 20% discount code:</p>
                <div style='background:#d8f3dc;border-radius:8px;padding:1.5rem;margin:1.5rem 0'>
                    <code style='font-size:2rem;font-weight:bold;color:#2d6a4f;letter-spacing:4px'>$coupon</code>
                </div>
                <p style='color:#666'>Valid on your first order. No minimum order value.</p>
                <a href='" . SITE_URL . "#products' style='display:inline-block;background:#2d6a4f;color:white;padding:0.8rem 2rem;border-radius:999px;text-decoration:none;font-weight:bold;margin-top:1rem'>Shop Now</a>
            </div>
        </div>
    </body></html>";

    mail($email, "Your 20% Off Coupon – FreshMart 🛒", $emailBody, $headers);

    sendSuccess([
        'message' => 'Subscribed! Check your email for your 20% off coupon.',
        'coupon' => $coupon
    ]);
}

// ==============================
//  ACTION: Checkout
// ==============================
function handleCheckout(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') sendError("POST required");

    $body = json_decode(file_get_contents('php://input'), true);

    if (empty($body['customer']) || empty($body['items'])) {
        sendError("Customer info and cart items are required");
    }

    $customer = $body['customer'];
    $items    = $body['items'];
    $coupon   = sanitize($body['coupon'] ?? '');

    // Validate customer
    $errors = validate($customer, [
        'name'    => ['required' => true, 'max' => 100],
        'email'   => ['required' => true, 'email' => true],
        'phone'   => ['required' => true, 'max' => 15],
        'address' => ['required' => true, 'max' => 500],
    ]);
    if ($errors) sendError(implode(', ', $errors));

    // Validate items
    if (!is_array($items) || count($items) === 0) sendError("Cart is empty");

    $pdo = getDB();

    // Calculate totals
    $subtotal = 0;
    $orderItems = [];

    foreach ($items as $item) {
        if (empty($item['id']) || empty($item['qty']) || $item['qty'] < 1) continue;

        // In real app, fetch prices from DB to avoid tampering
        // For demo, we use client-provided price
        $price = (float)($item['price'] ?? 0);
        $qty   = (int)$item['qty'];
        $subtotal += $price * $qty;

        $orderItems[] = [
            'product_id' => (int)$item['id'],
            'name'       => sanitize($item['name'] ?? 'Unknown'),
            'price'      => $price,
            'qty'        => $qty,
        ];
    }

    // Apply coupon
    $discount = 0;
    if ($coupon) {
        $couponRow = $pdo->prepare("SELECT id FROM newsletter_subscribers WHERE coupon_code = :coupon AND coupon_used = 0");
        $couponRow->execute(['coupon' => $coupon]);
        if ($couponRow->fetch()) {
            $discount = round($subtotal * 0.20, 2);
            // Mark coupon as used
            $pdo->prepare("UPDATE newsletter_subscribers SET coupon_used = 1 WHERE coupon_code = :coupon")->execute(['coupon' => $coupon]);
        }
    }

    $deliveryCharge = $subtotal >= 500 ? 0 : 49;
    $total = $subtotal - $discount + $deliveryCharge;

    // Save order
    $orderStmt = $pdo->prepare("
        INSERT INTO orders (customer_name, customer_email, customer_phone, delivery_address,
                            subtotal, discount, delivery_charge, total, coupon_used, status, created_at)
        VALUES (:name, :email, :phone, :address, :subtotal, :discount, :delivery, :total, :coupon, 'pending', NOW())
    ");
    $orderStmt->execute([
        'name'     => sanitize($customer['name']),
        'email'    => sanitize($customer['email']),
        'phone'    => sanitize($customer['phone']),
        'address'  => sanitize($customer['address']),
        'subtotal' => $subtotal,
        'discount' => $discount,
        'delivery' => $deliveryCharge,
        'total'    => $total,
        'coupon'   => $coupon ?: null,
    ]);
    $orderId = $pdo->lastInsertId();

    // Save order items
    $itemStmt = $pdo->prepare("
        INSERT INTO order_items (order_id, product_id, name, price, qty)
        VALUES (:order_id, :product_id, :name, :price, :qty)
    ");
    foreach ($orderItems as $oi) {
        $itemStmt->execute(['order_id' => $orderId, ...$oi]);
    }

    // Send confirmation email
    $headers  = "From: FreshMart <hello@freshmart.in>\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $itemsHtml = implode('', array_map(fn($i) =>
        "<tr><td>{$i['name']}</td><td>×{$i['qty']}</td><td>₹" . number_format($i['price'] * $i['qty'], 2) . "</td></tr>",
        $orderItems
    ));
    $mailBody = "
    <html><body style='font-family:sans-serif;background:#fefae0;padding:20px'>
        <div style='max-width:540px;margin:auto;background:#fff;border-radius:16px;overflow:hidden'>
            <div style='background:#2d6a4f;padding:2rem;color:white;text-align:center'>
                <h2>Order Confirmed! #ORD{$orderId} 🎉</h2>
            </div>
            <div style='padding:2rem'>
                <p>Hi " . sanitize($customer['name']) . ", your order has been placed!</p>
                <table width='100%' border='0' style='border-collapse:collapse'>
                    <thead><tr style='background:#d8f3dc'>
                        <th style='text-align:left;padding:8px'>Item</th>
                        <th>Qty</th><th>Price</th>
                    </tr></thead>
                    <tbody>$itemsHtml</tbody>
                    <tfoot>
                        <tr><td colspan='2'>Subtotal</td><td>₹" . number_format($subtotal, 2) . "</td></tr>
                        <tr><td colspan='2'>Discount</td><td>-₹" . number_format($discount, 2) . "</td></tr>
                        <tr><td colspan='2'>Delivery</td><td>₹$deliveryCharge</td></tr>
                        <tr style='font-weight:bold;font-size:1.1rem'>
                            <td colspan='2'>Total</td><td>₹" . number_format($total, 2) . "</td>
                        </tr>
                    </tfoot>
                </table>
                <p style='margin-top:1.5rem'>Estimated delivery: <strong>Today by 7 PM</strong> 🚚</p>
                <p style='color:#666;font-size:0.9rem'>Questions? Reply to this email or call +91 98765 43210</p>
            </div>
        </div>
    </body></html>";

    mail(sanitize($customer['email']), "Order Confirmed #ORD$orderId – FreshMart", $mailBody, $headers);
    mail(MAIL_TO, "New Order #ORD$orderId – ₹" . number_format($total, 2), $mailBody, $headers);

    sendSuccess([
        'message'  => "Order placed! Confirmation sent to {$customer['email']}",
        'order_id' => $orderId,
        'total'    => $total,
    ], 201);
}

// ==============================
//  ACTION: Get Products (API)
// ==============================
function handleGetProducts(): void {
    $products = [
        ['id'=>1,'name'=>'Organic Tomatoes','emoji'=>'🍅','category'=>'vegetables','price'=>45,'unit'=>'500g'],
        ['id'=>2,'name'=>'Fresh Avocado','emoji'=>'🥑','category'=>'fruits','price'=>89,'unit'=>'2 pcs'],
        // ... fetch from DB in production
    ];

    $category = $_GET['category'] ?? 'all';
    if ($category !== 'all') {
        $products = array_filter($products, fn($p) => $p['category'] === $category);
    }

    sendSuccess(['products' => array_values($products), 'count' => count($products)]);
}

// ==============================
//  ACTION: Setup DB Tables
// ==============================
function handleSetup(): void {
    $pdo = getDB();

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS contact_messages (
            id          INT AUTO_INCREMENT PRIMARY KEY,
            name        VARCHAR(100) NOT NULL,
            email       VARCHAR(255) NOT NULL,
            subject     VARCHAR(200) NOT NULL,
            message     TEXT NOT NULL,
            created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
            read_at     DATETIME NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE IF NOT EXISTS newsletter_subscribers (
            id              INT AUTO_INCREMENT PRIMARY KEY,
            email           VARCHAR(255) NOT NULL UNIQUE,
            coupon_code     VARCHAR(20) NOT NULL,
            coupon_used     TINYINT(1) DEFAULT 0,
            subscribed_at   DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE IF NOT EXISTS orders (
            id                  INT AUTO_INCREMENT PRIMARY KEY,
            customer_name       VARCHAR(100) NOT NULL,
            customer_email      VARCHAR(255) NOT NULL,
            customer_phone      VARCHAR(15) NOT NULL,
            delivery_address    TEXT NOT NULL,
            subtotal            DECIMAL(10,2) NOT NULL,
            discount            DECIMAL(10,2) DEFAULT 0,
            delivery_charge     DECIMAL(10,2) DEFAULT 0,
            total               DECIMAL(10,2) NOT NULL,
            coupon_used         VARCHAR(20) NULL,
            status              ENUM('pending','confirmed','dispatched','delivered','cancelled') DEFAULT 'pending',
            created_at          DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at          DATETIME ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE IF NOT EXISTS order_items (
            id          INT AUTO_INCREMENT PRIMARY KEY,
            order_id    INT NOT NULL,
            product_id  INT NOT NULL,
            name        VARCHAR(200) NOT NULL,
            price       DECIMAL(10,2) NOT NULL,
            qty         INT NOT NULL,
            FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    sendSuccess(['message' => 'Database tables created successfully!']);
}
?>