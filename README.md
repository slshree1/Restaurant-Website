<div align="center">

<br/>

# 🍽️ &nbsp; Z o o m a t o &nbsp; 🍽️
### *— Online Food & Restaurant Website —*

<br/>

> *" Take a taste, come join us. Life is so endlessly delicious. "*

<br/>

![HTML5](https://img.shields.io/badge/HTML5-%23E34F26.svg?style=flat-square&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-%231572B6.svg?style=flat-square&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-%23F7DF1E.svg?style=flat-square&logo=javascript&logoColor=black)
![PHP](https://img.shields.io/badge/PHP-%238892BF.svg?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-%234479A1.svg?style=flat-square&logo=mysql&logoColor=white)
![FontAwesome](https://img.shields.io/badge/Font_Awesome-528DD7?style=flat-square&logo=font-awesome&logoColor=white)

</div>

---

<div align="center">

```
╔══════════════════════════════════════════════════════════════╗
║                                                              ║
║            🌟  W E L C O M E   T O   Z O O M A T O          ║
║                                                              ║
║         Amazing Taste  ·  Less Price  ·  Free Delivery       ║
║              Award-Winning Feedback  ·  Easy Login           ║
║                                                              ║
╚══════════════════════════════════════════════════════════════╝
```

</div>

---

## 📖 About The Project

**Zoomato** is a fully responsive, Zomato-inspired restaurant and food ordering website built using **HTML, CSS, JavaScript, and PHP with MySQL**. It features a beautifully designed landing page with food item showcases, customer reviews, a blog section, and a complete user authentication system backed by a database.

> ⚠️ **Note:** This is a frontend/learning project. All content (reviews, blogs, contact details) uses placeholder data intended to be replaced with real information before deployment.

---

## 🗺️ Site Navigation

```
index.html  (Main Entry)
    │
    ├── 🏠  Home           →  Hero banner · tagline · CTA buttons
    ├── ℹ️  About          →  Quality highlights (Taste, Price, Awards, Delivery)
    ├── 🍔  Products       →  Food item gallery (12+ menu images)
    ├── ⭐  Reviews        →  Customer testimonials grid
    ├── 📰  Blogs          →  Ice Cream · Fried Chicken · Cheese Burst Burger
    ├── 📞  Contact        →  Footer with app links & payment methods
    └── 🔐  Login          →  PHP + MySQL authentication system
```

---

## ✨ Page Breakdown

<table>
<thead>
  <tr>
    <th>🗂️ File / Folder</th>
    <th>📝 What's Inside</th>
  </tr>
</thead>
<tbody>
  <tr>
    <td><code>index.html</code></td>
    <td>Full single-page website — hero, about, menu, reviews, blogs, footer</td>
  </tr>
  <tr>
    <td><code>home.html</code></td>
    <td>Hero section component — chef image + animated tagline + CTA buttons</td>
  </tr>
  <tr>
    <td><code>about.html</code></td>
    <td>About the restaurant — quality, values, brand story</td>
  </tr>
  <tr>
    <td><code>review.html</code></td>
    <td>Customer reviews page — avatar + name + testimonial cards</td>
  </tr>
  <tr>
    <td><code>signup.html</code></td>
    <td>User registration form</td>
  </tr>
  <tr>
    <td><code>style.css</code></td>
    <td>Global styles — layout, colors, navbar, cards, footer, responsiveness</td>
  </tr>
  <tr>
    <td><code>script.js</code></td>
    <td>JS interactions — hamburger menu toggle, smooth scroll, AOS animations</td>
  </tr>
  <tr>
    <td><code>loginform with database/</code></td>
    <td>PHP login system connected to MySQL database</td>
  </tr>
  <tr>
    <td><code>page after login/</code></td>
    <td>Protected page shown only to authenticated users</td>
  </tr>
  <tr>
    <td><code>php data base/</code></td>
    <td>Database config, connection & query scripts</td>
  </tr>
  <tr>
    <td><code>MMY/</code></td>
    <td>Additional page assets / sub-module</td>
  </tr>
  <tr>
    <td><code>ITEMS IMG/</code></td>
    <td>15+ food item photos used in the product gallery</td>
  </tr>
  <tr>
    <td><code>OUR BLOGS/</code></td>
    <td>Blog thumbnail images (Ice Cream, Fried Chicken, Burger)</td>
  </tr>
  <tr>
    <td><code>images/</code></td>
    <td>General site images</td>
  </tr>
</tbody>
</table>

---

## 🍔 &nbsp; What's On The Menu

| Section | Highlights |
|---|---|
| 🎯 **Hero Banner** | Full-screen background · catchy tagline · Explore + Buy Now buttons |
| 🌟 **Quality Section** | 4 feature cards — Taste 🍴 · Price 💵 · Awards 🏆 · Delivery 🚚 |
| 🖼️ **Food Gallery** | 12-image responsive grid of food item photographs |
| ⭐ **Reviews** | Customer review cards with avatar images and testimonials |
| 📰 **Blog Posts** | 3 blog cards with food images, titles, excerpts & Read More buttons |
| 📱 **Footer** | App download links · Contact info · Payment method icons |
| 🔐 **Auth System** | Sign Up · Login · Session-based protected page (PHP + MySQL) |

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Structure | HTML5 |
| Styling | CSS3 (custom, responsive) |
| Interactivity | JavaScript (vanilla) |
| Icons | Font Awesome 6 |
| Animations | AOS Library (Animate On Scroll) |
| Auth Backend | PHP |
| Database | MySQL |
| Server | Apache (XAMPP / WAMP / LAMP) |

---

## 🚀 Getting Started

### 1 · Clone the repository

```bash
git clone https://github.com/slshree1/Restaurant-Website.git
```

### 2 · For static pages (no login)

Simply open `index.html` directly in your browser — no server needed!

```bash
# Just double-click or drag into your browser:
index.html
```

### 3 · For PHP login system (with database)

Move the project to your local server's web root:

```bash
# XAMPP on Windows
copy to → C:/xampp/htdocs/Restaurant-Website/

# LAMP on Linux
copy to → /var/www/html/Restaurant-Website/
```

Set up the database:

```sql
CREATE DATABASE zoomato;
-- Then import the SQL file from the `php data base/` folder
```

Update the DB connection in `php data base/` config file with your credentials:

```php
$host     = "localhost";
$username = "root";
$password = "";
$database = "zoomato";
```

Launch your Apache + MySQL services and visit:

```
http://localhost/Restaurant-Website/
```

---

## 📸 Sections Preview

```
┌─────────────────────────────────────────────┐
│  🌄  HERO    │ Tagline + Explore / Buy Now  │
├──────────────┼──────────────────────────────┤
│  🍴  ABOUT   │ Amazing Taste  ·  Less Price │
│              │ Award Winning  ·  Free Deliv │
├──────────────┼──────────────────────────────┤
│  🍔  MENU    │ 12-photo food gallery grid   │
├──────────────┼──────────────────────────────┤
│  ⭐  REVIEWS │ Customer review cards        │
├──────────────┼──────────────────────────────┤
│  📰  BLOGS   │ Ice Cream · Chicken · Burger │
├──────────────┼──────────────────────────────┤
│  📞  FOOTER  │ Apps · Contact · Pay Methods │
└─────────────────────────────────────────────┘
```

---

## 🔧 Customization Guide

Looking to make this your own? Here's what to update:

| What to Change | Where to Change It |
|---|---|
| Restaurant name & logo | `index.html` → `<header>` section |
| Hero tagline & buttons | `home.html` / `index.html` hero section |
| Food item images | Replace files in `ITEMS IMG/` folder |
| Blog content & images | Update cards in `index.html` + `OUR BLOGS/` folder |
| Review content | Update review cards in `index.html` & `review.html` |
| Contact details | Update the `footer` section in `index.html` |
| Colors & fonts | Edit `style.css` CSS variables / root styles |
| Database credentials | Edit config file in `php data base/` |

---

<div align="center">

---

🍕 Built with ❤️ using **HTML · CSS · JavaScript · PHP · MySQL**

*Drop a ⭐ if you liked it!*

</div>
