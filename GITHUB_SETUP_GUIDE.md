# 🚀 Push Butchery POS to GitHub - Complete Guide

## 📋 Prerequisites:

1. **Git installed** on your computer
2. **GitHub account** created
3. Your project location: `c:\xampp\htdocs\butchery pos`

---

## 🔧 Step 1: Install Git (If Not Already Installed)

### Check if Git is installed:
```cmd
git --version
```

### If not installed, download and install:
- Download from: https://git-scm.com/download/win
- Install with default settings
- Restart your terminal/PowerShell after installation

---

## 📁 Step 2: Create .gitignore File

This tells Git which files NOT to upload (like config files with passwords, uploads, etc.)

### Create the file:
I'll create a `.gitignore` file for you automatically.

---

## 🎯 Step 3: Initialize Git Repository

Open **PowerShell** or **Command Prompt** and run:

```powershell
# Navigate to your project folder
cd "c:\xampp\htdocs\butchery pos"

# Initialize Git repository
git init

# Check status
git status
```

---

## 📝 Step 4: Configure Git (First Time Only)

Set your name and email (will appear on commits):

```powershell
git config --global user.name "Your Name"
git config --global user.email "your.email@example.com"
```

Example:
```powershell
git config --global user.name "John Doe"
git config --global user.email "john@example.com"
```

---

## ➕ Step 5: Add Files to Git

```powershell
# Add all files to staging
git add .

# Check what will be committed
git status

# Make your first commit
git commit -m "Initial commit: Butchery POS System"
```

---

## 🌐 Step 6: Create GitHub Repository

### On GitHub Website:

1. **Go to:** https://github.com
2. **Click:** "+" icon (top right) → "New repository"
3. **Repository name:** `butchery-pos` (or any name you want)
4. **Description:** "Butchery Point of Sale System - PHP, MySQL, Bootstrap"
5. **Visibility:** 
   - **Private** (recommended for business projects)
   - **Public** (if you want to share)
6. **DON'T** check "Add README" or ".gitignore" (we already have them)
7. **Click:** "Create repository"

---

## 🔗 Step 7: Connect Local Project to GitHub

GitHub will show you commands. Use these:

```powershell
# Add remote repository (replace YOUR_USERNAME and REPO_NAME)
git remote add origin https://github.com/YOUR_USERNAME/butchery-pos.git

# Verify remote was added
git remote -v

# Push to GitHub (first time)
git branch -M main
git push -u origin main
```

### Example:
```powershell
git remote add origin https://github.com/johndoe/butchery-pos.git
git branch -M main
git push -u origin main
```

### You'll be prompted to login:
- **Username:** Your GitHub username
- **Password:** Use **Personal Access Token** (NOT your password)

---

## 🔑 Step 8: Create GitHub Personal Access Token

**GitHub doesn't accept passwords anymore. You need a token:**

1. **Go to:** https://github.com/settings/tokens
2. **Click:** "Generate new token" → "Generate new token (classic)"
3. **Note:** "Butchery POS Access"
4. **Expiration:** Choose duration (90 days, 1 year, or no expiration)
5. **Select scopes:**
   - ✅ `repo` (Full control of private repositories)
6. **Click:** "Generate token"
7. **Copy the token** (you'll only see it once!)
8. **Use this token as password** when Git asks

---

## 🔄 Step 9: Making Updates and Pushing Changes

### After making changes to your project:

```powershell
# 1. Navigate to project folder
cd "c:\xampp\htdocs\butchery pos"

# 2. Check what changed
git status

# 3. Add changed files
git add .
# Or add specific files:
# git add modules/stock/items.php
# git add modules/pos/terminal.php

# 4. Commit with descriptive message
git commit -m "Added image upload feature for items"

# 5. Push to GitHub
git push
```

---

## 📝 Good Commit Message Examples:

```powershell
git commit -m "Added image upload functionality to stock items"
git commit -m "Fixed admin login issue"
git commit -m "Optimized POS terminal layout - reduced card size"
git commit -m "Implemented purchase module with stock updates"
git commit -m "Updated dashboard with today's summary"
```

---

## 🔄 Daily Workflow:

### Every time you make changes:

```powershell
# Step 1: Check what changed
git status

# Step 2: Add files
git add .

# Step 3: Commit changes
git commit -m "Description of what you changed"

# Step 4: Push to GitHub
git push
```

### One-line command (after first setup):
```powershell
git add . && git commit -m "Your message here" && git push
```

---

## 📥 Step 10: Pull Changes (If Working from Multiple Computers)

If you update code on GitHub or another computer:

```powershell
# Pull latest changes
git pull

# Or pull from specific branch
git pull origin main
```

---

## 🌿 Working with Branches (Optional but Recommended)

### Create feature branch for new features:

```powershell
# Create and switch to new branch
git checkout -b feature/image-upload

# Make your changes...

# Add and commit
git add .
git commit -m "Implemented image upload"

# Push branch to GitHub
git push -u origin feature/image-upload

# Switch back to main branch
git checkout main

# Merge feature into main
git merge feature/image-upload

# Push merged main
git push
```

---

## 🚨 Troubleshooting:

### Issue 1: "Authentication failed"
**Solution:** Use Personal Access Token instead of password

### Issue 2: "Repository not found"
**Solution:** Check repository URL
```powershell
git remote -v
# If wrong, remove and re-add:
git remote remove origin
git remote add origin https://github.com/YOUR_USERNAME/CORRECT_REPO.git
```

### Issue 3: "Updates were rejected"
**Solution:** Pull first, then push
```powershell
git pull origin main --rebase
git push
```

### Issue 4: "Please tell me who you are"
**Solution:** Set your Git config
```powershell
git config --global user.name "Your Name"
git config --global user.email "your@email.com"
```

---

## 📊 Useful Git Commands:

```powershell
# Check repository status
git status

# View commit history
git log
git log --oneline

# View differences
git diff

# Undo last commit (keep changes)
git reset --soft HEAD~1

# Undo changes to a file
git checkout -- filename.php

# View remote repositories
git remote -v

# Create new branch
git branch feature-name

# Switch branches
git checkout branch-name

# Delete branch
git branch -d feature-name

# Clone repository (download to new location)
git clone https://github.com/username/repo.git
```

---

## 🎯 Best Practices:

### ✅ DO:
- Commit often with descriptive messages
- Pull before you push (if working with others)
- Use branches for new features
- Keep sensitive data in .gitignore
- Write clear commit messages

### ❌ DON'T:
- Commit database passwords or API keys
- Upload large files (database dumps, etc.)
- Commit directly to main without testing
- Use vague commit messages like "update" or "fix"
- Forget to pull before starting work

---

## 📁 What Gets Uploaded:

### ✅ Included in GitHub:
- All PHP files
- CSS/JS files
- Configuration templates
- Documentation (README.md)
- Database schema (SQL file)
- Module files

### ❌ Excluded (via .gitignore):
- Database connection credentials
- Uploaded images (uploads folder)
- Temporary files
- IDE settings
- Sensitive configuration

---

## 🔐 Security Tips:

1. **Never commit:**
   - Database passwords
   - API keys
   - Secret tokens

2. **Use environment variables** for sensitive data

3. **Create a config template:**
   ```php
   // config.template.php
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   ```
   Commit the template, not the actual config

4. **Keep repository private** for business projects

---

## 📱 GitHub Desktop (Alternative - Easier for Beginners)

If you prefer a GUI instead of command line:

1. **Download:** https://desktop.github.com
2. **Install** GitHub Desktop
3. **Login** with your GitHub account
4. **Add repository:** File → Add Local Repository
5. **Browse** to: `c:\xampp\htdocs\butchery pos`
6. **Publish** to GitHub
7. **Make changes** and see them in the app
8. **Commit** with a message
9. **Push** to GitHub with one click

Much easier! 👍

---

## ✅ Quick Start Summary:

```powershell
# 1. Navigate to project
cd "c:\xampp\htdocs\butchery pos"

# 2. Initialize Git
git init

# 3. Configure Git (first time)
git config --global user.name "Your Name"
git config --global user.email "your@email.com"

# 4. Add all files
git add .

# 5. First commit
git commit -m "Initial commit: Butchery POS System"

# 6. Add GitHub remote (replace with your URL)
git remote add origin https://github.com/YOUR_USERNAME/butchery-pos.git

# 7. Push to GitHub
git branch -M main
git push -u origin main
```

---

## 🎉 After Setup - Regular Updates:

```powershell
# Quick update workflow
cd "c:\xampp\htdocs\butchery pos"
git add .
git commit -m "Description of changes"
git push
```

---

**That's it! Your Butchery POS is now on GitHub and synced for every update!** 🚀

Need help with any step? Just ask! 😊
