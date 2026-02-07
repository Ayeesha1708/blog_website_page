# Dinesh Official Exporter - Blog CMS

A professional, elegant blog CMS built with PHP and MySQL for Dinesh Official Exporter.

## 🚀 Features (Elegant Theme)
*   **Design**: Navy Blue & Gold palette with "Playfair Display" typography.
*   **Admin Panel**: Manage posts, media, and categories.
*   **Frontend**: Responsive grid layout, search, and reading mode.
*   **Security**: Minimal dependencies, secure authentication.

## 🛠️ Setup Instructions (Localhost XAMPP)

1.  **Clone the Repo**:
    ```bash
    git clone https://github.com/StartUp-Dinesh/dinesh-blog.git
    ```
2.  **Database**:
    *   Start Apache/MySQL in XAMPP.
    *   Create a database `dinesh_blog`.
    *   Import `sql/install.sql`.
3.  **Config**:
    *   Edit `includes/config.php` if your folder name is different.

## 🔑 Default Admin Credentials
*   **Username**: `admin`
*   **Password**: `password`

## 📤 Publishing to GitHub
Since this is a local project, follow these steps to push it to your GitHub account:

1.  Open your terminal/command prompt in this folder (`c:\xampp\htdocs\Dynami_blog`).
2.  Initialize Git:
    ```bash
    git init
    git add .
    git commit -m "Initial commit of Elegant Blog CMS"
    ```
3.  Link to GitHub:
    ```bash
    git remote add origin <YOUR_GITHUB_REPO_URL>
    git branch -M main
    git push -u origin main
    ```

## ⚠️ Notes
*   **Images**: If seed images are missing, the site will show blue placeholders automatically. Please upload real images via the Admin Panel.
