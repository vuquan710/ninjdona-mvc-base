# Agricola Frontend

README đơn giản để chạy source local.

## Yêu cầu
- Node.js 18+ (khuyến nghị LTS)
- npm

## Cài đặt
```bash
npm install
```

## Chạy local (dev)
```bash
npm run dev
```

Sau khi chạy, mở:
- `http://127.0.0.1:5173/index.html`
- Hoặc các trang khác: `about.html`, `blog.html`, `shop.html`...

`dev` sẽ chạy:
- build CSS lần đầu
- watch SCSS (`watch:sass`)
- watch PostCSS/Tailwind (`watch:postcss`)
- Vite server để xem local

## Build CSS
```bash
npm run build
```

File output để include vào HTML/PHP:
- `public/css/dist/style.css`
- `public/css/dist/style.css.map`

## Cấu trúc chính
- `public/css/main.scss`: entry SCSS (import toàn bộ vendor + scss + tailwind)
- `public/css/tailwind.css`: config/theme Tailwind v4 (`@theme`, `@custom-variant`)
- `public/css/scss/**`: source SCSS
- `public/css/vendor/**`: CSS thư viện
- `public/css/temp/compiled.css`: file trung gian do Sass tạo
- `public/css/dist/style.css`: file CSS cuối cùng dùng trên site

## Lỗi thường gặp
- Nếu `npm run dev` lỗi `spawn EPERM` (Windows), chạy tách 3 terminal:
```bash
npm run watch:sass
npm run watch:postcss
vite
```
