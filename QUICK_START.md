# Quick Start: Publish to Packagist

## 🚀 5 Simple Steps

### 1. Create GitHub Repository
- Go to https://github.com/new
- Name: `php-locations`
- Make it **Public**
- Don't initialize with anything
- Click "Create repository"

### 2. Push Your Code
```bash
git init
git add .
git commit -m "Initial release"
git remote add origin https://github.com/YOUR_USERNAME/php-locations.git
git branch -M main
git push -u origin main
```

### 3. Create Version Tag
```bash
git tag -a v1.0.0 -m "Version 1.0.0"
git push origin v1.0.0
```

### 4. Submit to Packagist
- Go to https://packagist.org/packages/submit
- Enter: `https://github.com/YOUR_USERNAME/php-locations`
- Click "Check" then "Submit"

### 5. Done! 🎉
People can now install with:
```bash
composer require rence/php-locations
```

## 📝 Notes
- Replace `YOUR_USERNAME` with your GitHub username
- Repository must be **public**
- Always tag new versions (v1.0.1, v1.1.0, etc.)

