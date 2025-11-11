// vite.config.js

import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin'; // Giữ lại plugin Laravel

export default defineConfig({
    plugins: [
        laravel({
            // Đảm bảo đường dẫn này trỏ đúng đến các file của bạn
            input: [
                'resources/css/app.css', 
                'resources/js/app.js',
            ],
            refresh: true,
        }),
        // XÓA BỎ hoặc BÌNH LUẬN các dòng có chứa 'tailwindcss' hoặc '@tailwindcss/vite'
    ],
});