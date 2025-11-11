// resources/js/app.js

// Khởi tạo Axios và Bootstrap (giữ nguyên)
import axios from 'axios';
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;

// NHÚNG LOGIC TRANG CHỦ MỚI
import './pages/Home.js';