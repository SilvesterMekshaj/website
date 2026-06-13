<?php
$orderMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $product = htmlspecialchars($_POST["product"]);

    $orderMessage = "
    <div class='success'>
        <h3>Order Received!</h3>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Product:</strong> $product</p>
    </div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TechStore</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:#f5f5f5;
}

header{
    background:#111;
    color:white;
    padding:20px 10%;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

header ul{
    display:flex;
    list-style:none;
}

header ul li{
    margin-left:20px;
}

header ul li a{
    color:white;
    text-decoration:none;
}

.hero{
    background:linear-gradient(135deg,#007bff,#00c6ff);
    color:white;
    text-align:center;
    padding:100px 20px;
}

.hero h1{
    font-size:50px;
    margin-bottom:15px;
}

.hero p{
    font-size:20px;
}

.products{
    padding:60px 10%;
}

.products h2{
    text-align:center;
    margin-bottom:40px;
}

.product-container{
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:30px;
}

.product{
    background:white;
    width:300px;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

.product img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.product-info{
    padding:20px;
    text-align:center;
}

.product-info h3{
    margin-bottom:10px;
}

.product-info p{
    color:#666;
    margin-bottom:15px;
}

.product-info button{
    background:#007bff;
    color:white;
    border:none;
    padding:10px 20px;
    border-radius:5px;
    cursor:pointer;
}

.cart{
    text-align:center;
    margin:30px;
    font-size:22px;
    font-weight:bold;
}

.order-section{
    background:white;
    padding:50px 10%;
}

.order-section h2{
    text-align:center;
    margin-bottom:20px;
}

form{
    max-width:500px;
    margin:auto;
}

input,select{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:5px;
}

.submit-btn{
    width:100%;
    background:#28a745;
    color:white;
    border:none;
    padding:12px;
    cursor:pointer;
}

.success{
    max-width:500px;
    margin:20px auto;
    background:#d4edda;
    padding:20px;
    border-radius:5px;
}

footer{
    background:#111;
    color:white;
    text-align:center;
    padding:20px;
}

@media(max-width:768px){
    .product-container{
        flex-direction:column;
        align-items:center;
    }

    header{
        flex-direction:column;
        gap:15px;
    }
}
</style>
</head>

<body>

<header>
    <h2>TechStore</h2>

    <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#products">Products</a></li>
        <li><a href="#order">Order</a></li>
    </ul>
</header>

<section class="hero">
    <h1>Welcome to TechStore</h1>
    <p>The Best Electronics at Great Prices</p>
</section>

<div class="cart">
    Cart Items: <span id="cartCount">0</span>
</div>

<section class="products" id="products">
    <h2>Featured Products</h2>

    <div class="product-container">

        <div class="product">
            <img src="https://picsum.photos/300/220?1">
            <div class="product-info">
                <h3>Gaming Laptop</h3>
                <p>$899</p>
                <button onclick="addCart()">Add to Cart</button>
            </div>
        </div>

        <div class="product">
            <img src="https://picsum.photos/300/220?2">
            <div class="product-info">
                <h3>Smartphone</h3>
                <p>$499</p>
                <button onclick="addCart()">Add to Cart</button>
            </div>
        </div>

        <div class="product">
            <img src="https://picsum.photos/300/220?3">
            <div class="product-info">
                <h3>Wireless Headphones</h3>
                <p>$129</p>
                <button onclick="addCart()">Add to Cart</button>
            </div>
        </div>

    </div>
</section>

<section class="order-section" id="order">
    <h2>Place an Order</h2>

    <?php echo $orderMessage; ?>

    <form method="POST">

        <input type="text" name="name" placeholder="Full Name" required>

        <input type="email" name="email" placeholder="Email Address" required>

        <select name="product">
            <option>Gaming Laptop</option>
            <option>Smartphone</option>
            <option>Wireless Headphones</option>
        </select>

        <button class="submit-btn" type="submit">
            Submit Order
        </button>

    </form>
</section>

<footer>
    <p>&copy; 2026 TechStore. All Rights Reserved.</p>
</footer>

<script>
let cart = 0;

function addCart(){
    cart++;
    document.getElementById("cartCount").innerText = cart;
}
</script>

</body>
</html>