#!/bin/bash

# ===================================
# Jadwal Solat Travel - Setup Script
# ===================================

echo "🌙 Setting up Jadwal Solat Travel..."

# Colors
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Step 1: Install Composer Dependencies
echo -e "${BLUE}[1/5]${NC} Installing Composer dependencies..."
composer install
echo -e "${GREEN}✓ Composer dependencies installed${NC}\n"

# Step 2: Generate App Key
echo -e "${BLUE}[2/5]${NC} Generating application key..."
php artisan key:generate
echo -e "${GREEN}✓ Application key generated${NC}\n"

# Step 3: Install NPM Dependencies
echo -e "${BLUE}[3/5]${NC} Installing NPM dependencies..."
npm install
echo -e "${GREEN}✓ NPM dependencies installed${NC}\n"

# Step 4: Build Assets
echo -e "${BLUE}[4/5]${NC} Building assets..."
npm run build
echo -e "${GREEN}✓ Assets built${NC}\n"

# Step 5: Cache Clear
echo -e "${BLUE}[5/5]${NC} Clearing application cache..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
echo -e "${GREEN}✓ Cache cleared${NC}\n"

# Success Message
echo -e "${GREEN}================================${NC}"
echo -e "${GREEN}✨ Setup Complete!${NC}"
echo -e "${GREEN}================================${NC}\n"

echo "Next steps:"
echo -e "${YELLOW}1. Update .env file with your Google Maps API key:${NC}"
echo "   GOOGLE_MAPS_API_KEY=your_api_key"
echo ""
echo -e "${YELLOW}2. Run development server:${NC}"
echo "   php artisan serve"
echo ""
echo -e "${YELLOW}3. In another terminal, run Vite:${NC}"
echo "   npm run dev"
echo ""
echo -e "${YELLOW}4. Open browser:${NC}"
echo "   http://localhost:8000"
echo ""
echo -e "${GREEN}Happy coding! 🚀${NC}"
