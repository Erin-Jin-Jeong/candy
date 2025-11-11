// resources/js/pages/Home.js

// Hàm để định dạng giá tiền
const formatPrice = (price) => {
    return '$' + parseFloat(price).toFixed(2);
};

// Hàm tạo HTML Card cho một sản phẩm kẹo
const createProductCard = (product) => {
    return `
        <div class="col">
            <div class="card h-100 shadow-sm border-0">
                <img src="${product.image_url}" class="card-img-top" alt="${product.name}">
                <div class="card-body text-center d-flex flex-column">
                    <h5 class="card-title text-candy fw-bold">${product.name}</h5>
                    <p class="text-muted small">Hương vị: ${product.flavor}</p>
                    <p class="card-text fw-bolder fs-5 mt-auto">${formatPrice(product.price)}</p>
                    <button class="btn btn-success mt-2" data-product-id="${product.id}">
                        <i class="bi bi-bag-plus-fill me-1"></i> Thêm vào giỏ
                    </button>
                </div>
            </div>
        </div>
    `;
};

// Hàm chính để tải dữ liệu và hiển thị
const fetchAndRenderProducts = async () => {
    const productsContainer = document.getElementById('products-row');
    if (!productsContainer) return; // Dừng nếu không tìm thấy container

    try {
        // Gọi API của Laravel (Lưu ý: API prefix là /api)
        const response = await axios.get('/api/products');
        
        // Lấy mảng dữ liệu kẹo từ phản hồi
        const products = response.data.data; 

        // Xóa nội dung giả định và thêm sản phẩm thật
        productsContainer.innerHTML = ''; 
        
        products.forEach(product => {
            productsContainer.innerHTML += createProductCard(product);
        });

    } catch (error) {
        console.error('Lỗi khi tải dữ liệu kẹo:', error);
        productsContainer.innerHTML = '<div class="col-12"><p class="alert alert-danger">Không thể tải danh sách kẹo. Vui lòng thử lại sau.</p></div>';
    }
};

// Chạy hàm khi DOM đã tải xong
document.addEventListener('DOMContentLoaded', fetchAndRenderProducts);