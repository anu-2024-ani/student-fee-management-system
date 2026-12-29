# GitHub Guide

## 1. Create a repository

1. Sign in to GitHub.
2. Click **New repository**.
3. Name it `student-fee-management-system`.
4. Choose Public or Private as appropriate.
5. Do not upload real student records, passwords, database dumps containing personal data, or secrets.

## 2. Open the project in VS Code

Open the extracted `student_fee_management` folder in VS Code, then open Terminal → New Terminal.

## 3. Initialize Git and push

Run these commands from the project folder:

```bash
git init
git add .
git commit -m "Initial student fee management system"
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/student-fee-management-system.git
git push -u origin main
```

Replace `YOUR-USERNAME` with your GitHub username. If `origin` already exists, use `git remote set-url origin https://github.com/YOUR-USERNAME/student-fee-management-system.git`.

## 4. Future updates

```bash
git add .
git commit -m "Describe your changes"
git push
```

The `.gitignore` file excludes common local configuration and runtime files. Review it before pushing, and never commit real credentials or personal student data.
