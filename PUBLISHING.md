# How to Publish Your Package to Packagist

## Step 1: Create a GitHub Repository

1. Go to [GitHub.com](https://github.com) and sign in
2. Click the "+" icon in the top right → "New repository"
3. Repository name: `php-locations`
4. Description: "A pure PHP package for working with Countries, Cities, Areas, Languages and Currencies data"
5. Make it **Public** (required for Packagist)
6. **Don't** initialize with README, .gitignore, or license (you already have these)
7. Click "Create repository"

## Step 2: Initialize Git and Push Your Code

Run these commands in your project directory:

```bash
# Initialize git repository
git init

# Add all files (vendor is already in .gitignore)
git add .

# Make your first commit
git commit -m "Initial commit: PHP Locations package"

# Add your GitHub repository as remote (replace YOUR_USERNAME)
git remote add origin https://github.com/YOUR_USERNAME/php-locations.git

# Push to GitHub
git branch -M main
git push -u origin main
```

**Note:** Replace `YOUR_USERNAME` with your actual GitHub username.

## Step 3: Add Repository URL to composer.json

Add the repository information to your `composer.json`:

```json
{
  "name": "rence/php-locations",
  "description": "A pure PHP package for working with Countries, Cities, Areas, Languages and Currencies data",
  "license": "MIT",
  "autoload": {
    "psr-4": {
      "PhpLocations\\": "src/"
    }
  },
  "authors": [
    {
      "name": "Rence"
    }
  ],
  "require": {
    "php": "^8.2"
  },
  "require-dev": {
    "phpunit/phpunit": "^10.0"
  },
  "minimum-stability": "stable",
  "prefer-stable": true
}
```

Actually, you don't need to add the repository URL - Packagist will find it automatically when you submit.

## Step 4: Create a Release Tag

Packagist needs a version tag. Create your first release:

```bash
# Create a version tag
git tag -a v1.0.0 -m "Initial release"

# Push the tag to GitHub
git push origin v1.0.0
```

## Step 5: Submit to Packagist

1. Go to [Packagist.org](https://packagist.org)
2. Click "Submit" in the top menu
3. Enter your GitHub repository URL: `https://github.com/YOUR_USERNAME/php-locations`
4. Click "Check" - Packagist will verify your package
5. If everything looks good, click "Submit"

## Step 6: Set Up Auto-Update (Optional but Recommended)

After your package is approved:

1. Go to your package page on Packagist
2. Click "Settings" (gear icon)
3. Enable "GitHub Service Hook" or "Update" button
4. This will auto-update Packagist when you push new tags

## Step 7: Test Installation

Once published, test that others can install it:

```bash
# In a new directory, test installation
composer require rence/php-locations
```

## Important Notes

- **Version Tags**: Always create a git tag for new versions (v1.0.0, v1.0.1, etc.)
- **composer.lock**: Should be in .gitignore (already done)
- **vendor folder**: Should be in .gitignore (already done)
- **Public Repository**: Your GitHub repo must be public for free Packagist

## Your Package Will Be Available As:

```bash
composer require rence/php-locations
```

That's it! Your package will be available to everyone via Composer! 🎉

