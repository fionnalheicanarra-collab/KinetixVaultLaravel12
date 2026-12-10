<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KinetixVault | Premium Collectibles</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #101010;
            color: #fff;
            font-family: Arial, sans-serif;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 8%;
            background: #171717;
            border-bottom: 1px solid #333;
        }

        .logo {
            color: #d5ad65;
            font-size: 25px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        nav a {
            color: #ddd;
            text-decoration: none;
            margin-left: 25px;
            font-size: 14px;
        }

        nav a:hover {
            color: #d5ad65;
        }

        .hero {
            min-height: 480px;
            padding: 100px 8%;
            display: flex;
            align-items: center;
            background: linear-gradient(90deg, #101010 35%, #101010bb),
            url('https://images.unsplash.com/photo-1608889175123-8ee362201f81?q=80&w=1600')
            center/cover;
        }

        .hero-content {
            max-width: 600px;
        }

        .hero h1 {
            font-size: 55px;
            margin-bottom: 20px;
        }

        .hero h1 span {
            color: #d5ad65;
        }

        .hero p {
            color: #bbb;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .hero button {
            background: #d5ad65;
            border: none;
            padding: 14px 30px;
            font-weight: bold;
            cursor: pointer;
        }

        .section {
            padding: 65px 8%;
        }

        .section h2 {
            font-size: 30px;
            margin-bottom: 15px;
        }

        .section p {
            color: #aaa;
            margin-bottom: 30px;
        }

        .categories {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .category {
            background: #202020;
            padding: 35px 20px;
            text-align: center;
            border: 1px solid #333;
        }

        .category h3 {
            color: #d5ad65;
            margin-bottom: 10px;
        }

        .category p {
            margin: 0;
            font-size: 13px;
        }

        footer {
            background: #171717;
            padding: 25px;
            text-align: center;
            color: #888;
            border-top: 1px solid #333;
        }

        @media(max-width: 700px) {
            header {
                flex-direction: column;
                gap: 20px;
            }

            nav a {
                margin: 0 7px;
                font-size: 12px;
            }

            .hero h1 {
                font-size: 38px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">KINETIXVAULT</div>

    <nav>
        <a href="/">Home</a>
        <a href="/products">Products</a>
        <a href="#">Categories</a>
        <a href="#">About</a>
    </nav>
</header>

<section class="hero">
    <div class="hero-content">
        <h1>COLLECT THE <span>EXTRAORDINARY.</span></h1>

        <p>
            Discover premium figures, anime collectibles, model kits,
            and limited edition pieces. Find your next favorite addition
            to your collection at KinetixVault.
        </p>

        <button onclick="window.location.href='/products'">
            EXPLORE COLLECTION
        </button>
    </div>
</section>

<section class="section">
    <h2>EXPLORE CATEGORIES</h2>
    <p>Find collectibles that match your passion.</p>

    <div class="categories">
        <div class="category">
            <h3>Anime Figures</h3>
            <p>Favorite characters and anime icons.</p>
        </div>

        <div class="category">
            <h3>Robot Figures</h3>
            <p>Mecha designs and robotic collectibles.</p>
        </div>

        <div class="category">
            <h3>Model Kits</h3>
            <p>Build and customize your collection.</p>
        </div>

        <div class="category">
            <h3>Premium Statues</h3>
            <p>Detailed and exclusive display pieces.</p>
        </div>
    </div>
</section>

<footer>
    © 2026 KinetixVault. All Rights Reserved.
</footer>

</body>
</html>
