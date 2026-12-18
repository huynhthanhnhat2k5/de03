# Đề 04 – Ứng dụng Quản lý User (PHP + MySQL + CI/CD + Docker)

Ứng dụng PHP + MySQL quản lý bảng `user(id, name)` hỗ trợ hiển thị danh sách và thêm user mới.

## Chạy local bằng Docker Compose

```bash
docker compose up -d --build
```

Truy cập: `http://localhost:8088`

Dữ liệu MySQL được lưu bền vững bằng named volume `de04_mysql_data`.

## Chạy từ Docker Hub Image

```bash
docker pull thanhnhat1/de04:latest
docker run -d -p 8089:8080 --name de04_standalone thanhnhat1/de04:latest
```

## Deploy tự động (CI/CD)

- Workflow tại `.github/workflows/deploy.yml` tự động kiểm tra cú pháp PHP (`php -l`) khi có Pull Request hoặc push lên `main`.
- Khi push hoặc merge Pull Request vào `main`, GitHub Actions gọi Render Deploy Hook qua GitHub Secret `RENDER_DEPLOY_HOOK_URL` để triển khai lên Render Free.
