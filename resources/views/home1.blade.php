<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candy Shop - Thế giới Kẹo Ngọt</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        /* CSS custom nhỏ cho Candy Shop */
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        .bg-candy {
            background-color: #f7a3c3; /* Màu hồng kẹo */
        }
        .text-candy {
            color: #d1005a;
        }
    </style>
</head>
<body class="bg-light">

    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand text-danger fw-bolder" href="/">
                    <i class="bi bi-balloon-heart-fill me-2"></i> Candy Shop
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link" href="#">Kẹo cứng</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">Sô cô la</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">Kẹo nhập khẩu</a></li>
                    </ul>
                    <div class="d-flex">
                        <a class="btn btn-outline-danger me-2 position-relative" href="#">
                            <i class="bi bi-cart-fill"></i> Giỏ hàng 
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                0
                            </span>
                        </a>
                        <a class="btn btn-primary" href="#">Đăng nhập</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        
        <section id="hero-banner" class="mb-5">
            <div class="p-5 text-center bg-candy text-white rounded-3 shadow">
                <h1 class="display-4 fw-bold">GIẢM NGAY 30% CHO KẸO DẺO!</h1>
                <p class="lead">Hàng trăm hương vị mới đang chờ bạn khám phá. Giao hàng miễn phí cho đơn hàng trên $50.</p>
                <a class="btn btn-warning btn-lg mt-3 fw-bold" href="#">Khám Phá Ngay <i class="bi bi-arrow-right-short"></i></a>
            </div>
            
        </section>


        <section id="featured-products" class="mb-5">
            <h2 class="text-center mb-4 text-candy fw-bold border-bottom pb-2">🍭 Kẹo Ngọt Được Yêu Thích Nhất</h2>
            
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4" id="products-row">
                
                <div class="col-12 text-center">
                    <div class="spinner-border text-danger" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p>Đang tải kẹo...</p>
                </div>
                
            </div>
            <div class="text-center mt-4">
                <a href="#" class="btn btn-outline-danger btn-lg">Xem Tất Cả Kẹo <i class="bi bi-arrow-right"></i></a>
            </div>
        </section>
        {{-- <section id="featured-products" class="mb-5">
            <h2 class="text-center mb-4 text-candy fw-bold border-bottom pb-2">🍭 Kẹo Ngọt Được Yêu Thích Nhất</h2>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                
                {{-- @php
                    // Dữ liệu giả định (sẽ được thay thế bằng API sau)
                    $mock_products = [
                        ['name' => 'Kẹo Sô cô la Dâu', 'price' => 5.99, 'flavor' => 'Dâu Tây', 'image' => '/images/chocolate_strawberry.jpg'],
                        ['name' => 'Kẹo Dẻo Gấu', 'price' => 3.50, 'flavor' => 'Tổng hợp', 'image' => '/images/gummy_bears.jpg'],
                        ['name' => 'Kẹo Cứng Bạc Hà', 'price' => 4.25, 'flavor' => 'Bạc Hà', 'image' => '/images/mint_candy.jpg'],
                        ['name' => 'Kẹo Mút Trái Cây', 'price' => 2.00, 'flavor' => 'Cam & Chanh', 'image' => '/images/fruit_lollipop.jpg'],
                    ];
                @endphp

                @foreach ($mock_products as $product)
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="{{ $product['image'] }}" class="card-img-top" alt="{{ $product['name'] }}">
                            <div class="card-body text-center d-flex flex-column">
                                <h5 class="card-title text-candy fw-bold">{{ $product['name'] }}</h5>
                                <p class="text-muted small">Hương vị: {{ $product['flavor'] }}</p>
                                <p class="card-text fw-bolder fs-5 mt-auto">${{ number_format($product['price'], 2) }}</p>
                                <button class="btn btn-success mt-2" data-product-id="{{ $loop->index }}">
                                    <i class="bi bi-bag-plus-fill me-1"></i> Thêm vào giỏ
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach --}}
                
            {{-- </div>
            <div class="text-center mt-4">
                <a href="#" class="btn btn-outline-danger btn-lg">Xem Tất Cả Kẹo <i class="bi bi-arrow-right"></i></a>
            </div>
        </section> --}} 
        
        <section id="candy-categories" class="my-5">
            <h2 class="text-center mb-4 text-primary fw-bold">Danh Mục Kẹo Chính</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card bg-info text-white text-center p-3 shadow-sm border-0">
                        <h4 class="card-title">Sô cô la Hảo hạng</h4>
                        <p>Dòng sản phẩm cao cấp, tinh tế.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-white text-center p-3 shadow-sm border-0">
                        <h4 class="card-title">Kẹo Dẻo & Kẹo Mút</h4>
                        <p>Đa dạng hương vị, dành cho trẻ em.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-warning text-dark text-center p-3 shadow-sm border-0">
                        <h4 class="card-title">Kẹo Nhập khẩu</h4>
                        <p>Các thương hiệu kẹo nổi tiếng thế giới.</p>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <footer class="bg-dark text-white pt-4 pb-2 mt-5">
        <div class="container text-center">
            <p>&copy; 2025 Candy Shop. Mọi Quyền Được Bảo Lưu.</p>
            <div class="d-flex justify-content-center">
                <a href="#" class="text-white mx-2"><i class="bi bi-facebook"></i></a>
                <a href="#" class="text-white mx-2"><i class="bi bi-instagram"></i></a>
            </div>
        </div>
    </footer>

    <script>
    const cartCountSpan = document.querySelector('.btn-outline-danger .badge');

    // Load số lượng giỏ hàng khi load trang
    fetch('/cart/count')
        .then(res => res.json())
        .then(res => cartCountSpan.textContent = res.cart_count);

    // Bắt sự kiện nút thêm vào giỏ
    document.querySelectorAll('.btn-success').forEach(btn => {
        btn.addEventListener('click', function() {
            const productId = this.dataset.productId;

            fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ product_id: productId })
            })
            .then(res => res.json())
            .then(res => {
                if(res.status === 'success') {
                    cartCountSpan.textContent = res.cart_count;
                } else {
                    alert(res.message);
                }
            });
        });
    });
</script>

</body>
</html>