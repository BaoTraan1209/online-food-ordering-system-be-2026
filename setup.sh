
#!/bin/bash

set -e

# ==========================================
# SushiKawaii SOA - Automatic Setup
# ==========================================

PROJECT_ROOT="$(cd "$(dirname "$0")" && pwd)"
cd "$PROJECT_ROOT"

GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m'

info() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

warn() {
    echo -e "${YELLOW}[WARN]${NC} $1"
}

error() {
    echo -e "${RED}[ERROR]${NC} $1"
    exit 1
}

echo ""
echo "=========================================="
echo "     SUSHIKAWAII SOA - SETUP"
echo "=========================================="
echo ""

# 1. Check Docker
command -v docker >/dev/null 2>&1 || error "Docker chưa được cài đặt."

docker info >/dev/null 2>&1 || error "Docker chưa chạy. Hãy mở Docker Desktop."

docker compose version >/dev/null 2>&1 || error "Docker Compose chưa được cài đặt."

info "Docker đã sẵn sàng."

# 2. Check docker-compose.yml
[ -f "docker-compose.yml" ] || error "Không tìm thấy docker-compose.yml."

# 3. Create .env files
info "Đang kiểm tra các file .env..."

PROJECTS=(
    "api-gateway"
    "services/auth-service"
    "services/delivery-service"
    "services/inventory-service"
    "services/order-service"
    "services/payment-service"
    "services/restaurant-service"
    "services/tuition-service"
)

for dir in "${PROJECTS[@]}"; do

    if [ ! -d "$dir" ]; then
        warn "Không tìm thấy thư mục $dir"
        continue
    fi

    if [ -f "$dir/.env" ]; then
        info "$dir/.env đã tồn tại, giữ nguyên."
        continue
    fi

    if [ ! -f "$dir/.env.example" ]; then
        warn "$dir không có .env.example, bỏ qua."
        continue
    fi

    cp "$dir/.env.example" "$dir/.env"
    info "Đã tạo $dir/.env"
done

# 4. Generate APP_KEY if empty
info "Đang kiểm tra APP_KEY..."

for dir in "${PROJECTS[@]}"; do

    ENV_FILE="$dir/.env"

    [ -f "$ENV_FILE" ] || continue

    CURRENT_KEY=$(grep '^APP_KEY=' "$ENV_FILE" | head -n 1 | cut -d '=' -f 2-)

    if [ -z "$CURRENT_KEY" ]; then

        NEW_KEY="base64:$(openssl rand -base64 32 | tr -d '\n')"

        if grep -q '^APP_KEY=' "$ENV_FILE"; then
            perl -i -pe "s|^APP_KEY=.*|APP_KEY=$NEW_KEY|" "$ENV_FILE"
        else
            echo "APP_KEY=$NEW_KEY" >> "$ENV_FILE"
        fi

        info "Đã tạo APP_KEY cho $dir"
    fi
done

# 5. Validate Docker Compose
info "Đang kiểm tra Docker Compose..."

docker compose config -q || error "docker-compose.yml có cấu hình không hợp lệ."

# 6. Build and start containers
info "Đang build và khởi chạy toàn bộ hệ thống..."

docker compose up -d --build

# 7. Display status
echo ""
info "Đã gửi yêu cầu khởi chạy Docker containers."

docker compose ps

echo ""
echo "=========================================="
echo "        SETUP HOÀN TẤT!"
echo "=========================================="
echo ""
echo "API Gateway: http://localhost"
echo ""
echo "Xem trạng thái:"
echo "  docker compose ps"
echo ""
echo "Xem logs:"
echo "  docker compose logs -f"
echo ""
echo "Dừng hệ thống:"
echo "  docker compose down"
echo ""
echo "=========================================="
