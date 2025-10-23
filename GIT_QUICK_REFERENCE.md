# 🚀 Git & GitHub Quick Reference Card

## 📋 First Time Setup (Do Once)

### 1. Install Git
- Download: https://git-scm.com/download/win
- Install with default settings

### 2. Run Setup Script
```cmd
cd "c:\xampp\htdocs\butchery pos"
setup_git.bat
```
Follow the prompts!

---

## ⚡ Daily Workflow (Every Update)

### Option 1: Using Batch Script (EASIEST)
```cmd
cd "c:\xampp\htdocs\butchery pos"
git_update.bat
```
Enter your commit message and done!

### Option 2: Manual Commands
```cmd
cd "c:\xampp\htdocs\butchery pos"
git add .
git commit -m "Description of changes"
git push
```

---

## 📝 Commit Message Examples

✅ Good:
- "Added image upload feature to stock items"
- "Fixed purchase module bind_param error"
- "Optimized POS terminal layout - reduced card size"
- "Updated dashboard with receivables and payables"

❌ Bad:
- "update"
- "fix"
- "changes"
- "stuff"

---

## 🔧 Common Commands

### Check Status
```cmd
git status
```

### View Changes
```cmd
git diff
```

### View History
```cmd
git log --oneline
```

### Pull Latest Changes
```cmd
git pull
```

### Push Changes
```cmd
git push
```

---

## 🆘 Troubleshooting

### Problem: "Authentication failed"
**Solution:** Use Personal Access Token
1. Go to: https://github.com/settings/tokens
2. Generate new token (classic)
3. Select "repo" scope
4. Copy token
5. Use as password when Git asks

### Problem: "Updates were rejected"
**Solution:**
```cmd
git pull
git push
```

### Problem: "Please tell me who you are"
**Solution:**
```cmd
git config --global user.name "Your Name"
git config --global user.email "your@email.com"
```

### Problem: Wrong commit message
**Solution:** (before pushing)
```cmd
git commit --amend -m "Correct message"
git push
```

---

## 🎯 Quick Commands Cheat Sheet

| Action | Command |
|--------|---------|
| Initialize repo | `git init` |
| Check status | `git status` |
| Add all files | `git add .` |
| Add specific file | `git add filename.php` |
| Commit | `git commit -m "message"` |
| Push | `git push` |
| Pull | `git pull` |
| View log | `git log` |
| View remote | `git remote -v` |
| Clone repo | `git clone URL` |

---

## 📁 Files to NEVER Commit

✅ Safe to commit:
- PHP files
- CSS/JS files
- SQL schema files
- Documentation

❌ Never commit:
- Database passwords (config/database.php)
- Uploaded images (uploads/)
- API keys
- .env files
- Personal settings

*Already protected by .gitignore!*

---

## 🌿 Branch Workflow (Advanced)

### Create Feature Branch
```cmd
git checkout -b feature/new-feature
```

### Make changes and commit
```cmd
git add .
git commit -m "Implemented new feature"
```

### Push branch
```cmd
git push -u origin feature/new-feature
```

### Switch back to main
```cmd
git checkout main
```

### Merge feature
```cmd
git merge feature/new-feature
git push
```

---

## ⚙️ Setup Personal Access Token

1. **Go to:** https://github.com/settings/tokens
2. **Click:** "Generate new token" → "Generate new token (classic)"
3. **Name:** "Butchery POS"
4. **Expiration:** 90 days (or longer)
5. **Scopes:** Check ✅ `repo`
6. **Click:** "Generate token"
7. **Copy token** (save it somewhere safe!)
8. **Use as password** when Git prompts

---

## 🔄 Update Workflow Diagram

```
Make Changes → git add . → git commit -m "msg" → git push
     ↓                                              ↓
   Edit Code                                   To GitHub
```

---

## 💡 Pro Tips

1. **Commit Often** - Small, frequent commits better than one big commit
2. **Descriptive Messages** - Future you will thank you
3. **Pull Before Push** - Avoid conflicts
4. **Use Branches** - For experimental features
5. **Test Before Commit** - Make sure code works
6. **Backup Important Data** - Git is not a backup solution for uploads

---

## 📞 Need Help?

- **GitHub Docs:** https://docs.github.com
- **Git Docs:** https://git-scm.com/doc
- **Visual Git:** https://desktop.github.com

---

**Save this file for quick reference!** 📌
