<?php 




// مثال على خطأ بسيط لتجربة ظهور الأخطاء


session_start();
//$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'ar';


?>



<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة مقهى طوكيو</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
	* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Cairo', sans-serif;
}

body {
    background-color: #000;
    color: #fff;
}

/* رأس الصفحة */
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #000;
    padding: 10px 20px;
    position: relative;
}

.menu-text {
    font-size: 18px;
    font-weight: bold;
	
	margin-right: 30px;
}

.logo {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    margin: 0; /* إزالة أي مسافات زائدة */
    padding: 0;

}

/* تكبير الشعار دون إضافة مسافات */
.logo img {
    max-height: 50px; /* تقليل الحجم ليكون متناسقًا */
    max-width: 100px;
    width: auto;
    height: auto;
    display: block;
}

.menu-icon {
    font-size: 40px;
    cursor: pointer;
}

/* أزرار التصنيفات */
.tabs {
    overflow-x: auto;
    white-space: nowrap;
    scroll-behavior: smooth;
    display: flex;
    -webkit-overflow-scrolling: touch; /* دعم اللمس على الهواتف */
    position: relative;
    z-index: 2; /* تأكيد ظهور القائمة فوق الشعار */
}

.tabs::-webkit-scrollbar {
    display: none; /* إخفاء شريط التمرير في Chrome و Safari */
}

.tabs-container {
    display: inline-flex; /* ترتيب الأزرار بجانب بعضها */
}

.tabs button {
    background: none;
    border: none;
    color: #fff;
    padding: 10px 20px;
    font-size: 16px;
    cursor: pointer;
    white-space: nowrap; /* يمنع كسر النص */
    flex-shrink: 0; /* يمنع تغيير حجم الأزرار عند التمرير */
}

.tabs button.active {
    font-weight: bold;
    border-bottom: 2px solid #ff0000;
}


/* شريط البحث */
.search-bar {
    display: flex;
    justify-content: center;
    padding: 10px;
    background-color: #1e1e1e;
}

.search-bar input {
    width: 90%;
    padding: 10px;
    border: none;
    border-radius: 20px;
    text-align: right;
}

/* شبكة المنتجات */
.product-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    padding: 20px;
    position: relative;
}
		.product-card:nth-child(odd) {
    transform: translateX(-10px); /* تحريك الكروت اليسرى قليلًا إلى اليسار */
}

.product-card:nth-child(even) {
    transform: translateX(10px); /* تحريك الكروت اليمنى قليلًا إلى اليمين */
}

.product-card {
    background-color: #fff;
    border-radius: 10px;
    text-align: center;
   
    position: relative;
    overflow: hidden;
}

.product-card img {
    width: 100%;
   
    border-radius: 10px 10px 10px 10px;
   
}

.product-card h3 {
    margin: 5px;
    font-size: 16px;
    color: #000;
}

.product-card p {
    color: #ff0000;
    font-size: 16px;
    font-weight: bold;
}

/* العلامة المائية */
.watermark {
    position: fixed; /* تثبيتها في مكان محدد */
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%); /* محاذاتها في المنتصف */
    opacity: 0.2; /* تقليل الشفافية */
    z-index: -1; /* وضعها في الخلفية */
    width: 600px; /* زيادة الحجم */
    height: auto;
    pointer-events: none; /* منع التفاعل مع الصورة */
}

.watermark img {
    width: 100%; /* جعل الصورة تأخذ الحجم المحدد */
    height: auto;
}

		
footer {
    background-color: #d40000;
    color: #fff;
    padding: 10px 0; /* تقليل التباعد العام */
    width: 100%;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 5px; /* تقليل المسافة بين العناصر */
}

/* النص العلوي */
.footer-text {
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 5px;
}
.footer-line {
    width: 80%;
    height: 2px;
    background-color: white;
    margin-bottom: 5px;
}
		
.footer-logo {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-top: -5px; /* إزالة أي مسافات زائدة */
    padding: 0;
    height: auto; /* السماح بتعديل الحجم تلقائيًا */
}

.footer-logo img {
	width: 80px;
    height: 60px;
  
   
}


.social-icons {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin: 10px 0;
}

.social-icons a img {
    width: 40px;
    height: 40px;
    filter: invert(1); /* يجعل الأيقونات باللون الأبيض */
    transition: transform 0.3s ease;
}

.social-icons a:hover img {
    transform: scale(1.1); /* تكبير الأيقونات عند التمرير */
}


.search-bar {
    position: relative;
    display: flex;
    justify-content: center;
    padding: 10px;
    background-color: transparent; /* إزالة الخلفية */
    margin-bottom: 10px;
}

#search-input {
    width: 90%;
    height: 24px; /* ضبط الارتفاع */
    padding: 5px 10px;
    border: 1px solid #ccc; /* حدود خفيفة */
    border-radius: 20px;
    text-align: right;
    font-size: 14px; /* حجم الخط مناسب */
    background-color: white; /* خلفية بيضاء */
    color: black; /* لون النص */
}

/* تنسيق صندوق الاقتراحات */
.suggestions-box {
    position: absolute;
    top: 100%; /* يظهر مباشرة أسفل مربع البحث */
    right: 5%; /* محاذاة مع مربع البحث */
    width: 90%;
    background-color: #fff;
    border: 1px solid #ccc;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    z-index: 1; /* خلف مربع البحث */
    display: none; /* يتم إظهاره عند وجود نتائج */
    max-height: 200px; /* تحديد ارتفاع أقصى مع إمكانية التمرير */
    overflow-y: auto;
}

.suggestions-box div {
    padding: 10px;
    cursor: pointer;
    border-bottom: 1px solid #eee;
    color: #333;
}

.suggestions-box div:last-child {
    border-bottom: none;
}

.suggestions-box div:hover {
    background-color: #f1f1f1;
}
		
		
/* الشريط الجانبي (مخفي افتراضيًا) */
/* الشريط الجانبي - افتراضيًا مخفي خارج الشاشة */
.sidebar {
    width: 250px;
    background-color: #000;
    color: #fff;
    padding: 20px;
    position: fixed;
    height: 100%;
    top: 0;
    transition: transform 0.3s ease;
    z-index: 1000;
}
		
		/* عند كون الاتجاه عربي (rtl) - اجعل الشريط الجانبي على اليمين */
[dir="rtl"] .sidebar {
    right: -250px; /* مخفي خارج الشاشة */
    left: auto;
}
		[dir="ltr"] .menu-text {
   margin-left: 30px; /* مخفي خارج الشاشة */
    
}

/* عند كون الاتجاه إنجليزي (ltr) - اجعل الشريط الجانبي على اليسار */
[dir="ltr"] .sidebar {
    left: -250px; /* مخفي خارج الشاشة */
    right: auto;
}

/* عند فتح القائمة في العربية */
[dir="rtl"] .sidebar.active {
    transform: translateX(-250px);
}

/* عند فتح القائمة في الإنجليزية */
[dir="ltr"] .sidebar.active {
  
	left: 0;
}

/* أيقونة القائمة */
.menu-icon {
    position: absolute;
    font-size: 30px;
    cursor: pointer;
    z-index: 1001;
}

/* عند كون الاتجاه عربي (rtl) - اجعل الأيقونة على اليمين */
[dir="rtl"] .menu-icon {
    right: 20px;
    left: auto;
}

/* عند كون الاتجاه إنجليزي (ltr) - اجعل الأيقونة على اليسار */
[dir="ltr"] .menu-icon {
    left: 20px;
    right: auto;
}

.sidebar h2 {
    font-size: 24px;
    margin-bottom: 20px;
    text-align: center;
    border-bottom: 1px solid #555;
    padding-bottom: 10px;
}

.sidebar ul {
    list-style: none;
}

.sidebar li {
    padding: 15px 10px;
    cursor: pointer;
    border-bottom: 1px solid #333;
    transition: background-color 0.3s;
}

.sidebar li:hover, .sidebar li.active {
    background-color: #d40000;
    color: #fff;
}

/* طبقة التظليل عند ظهور القائمة */
.overlay {
    position: fixed;
    top: 0;
    right: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: none;  /* مخفي افتراضيًا */
    z-index: 500;
}

/* إظهار الشريط الجانبي عند النقر */
.sidebar.active {
    left: 0;
}

.overlay.active {
    display: block;
}	
		
		
		
.social-icons {
    display: flex;
    justify-content: center;
    gap: 40px; /* زود الرقم حسب الحاجة */
    margin-top: -10px;
}
.social-icons a {
    margin: 0 10px; /* يضيف مسافة 20px من اليمين واليسار لكل أيقونة */
    color: white;
    font-size: 35px;
    transition: transform 0.3s ease, color 0.3s ease;
}

.social-icons a:hover {
    transform: scale(1.1);  /* تكبير الأيقونات عند التمرير */
    color: #d40000;  /* تغيير اللون عند التمرير */
}
		
		
.footer-container {
    display: flex;
    justify-content: space-between; /* لضبط العناصر على اليمين واليسار */
    align-items: center;
    width: 100%;
    padding: 10px 20px;
}

.contact-us {
    font-size: 18px;
    font-weight: bold;
    transition: all 0.3s ease;
}




/* تنسيق أزرار تغيير اللغة */
.language-switch {
    display: flex;
    justify-content: center;
    gap: 10px;
    padding: 10px;
    border-bottom: 1px solid #555;
}

.language-switch button {
    background: none;
    border: 1px solid #fff;
    color: #fff;
    padding: 5px 10px;
    font-size: 16px;
    cursor: pointer;
    border-radius: 5px;
    transition: 0.3s;
}

.language-switch button.active {
    background: #d40000;
    border-color: #d40000;
}

.language-switch button:hover {
    background: #fff;
    color: #000;
}
/* تحريك القائمة عند تغيير اللغة */


/* عند اختيار العربية، اجعلها على اليمين */


/* تحريك CONTACT US */

/* الوضع عند اختيار العربية */
	


	
	</style>
</head>
<body>
	<div class="watermark">
    <img src="images/tokyo.png" alt="Tokyo Cafe Logo">
</div>
	
     <!-- الشريط الجانبي للأصناف -->
    <div class="sidebar" id="sidebar">
		    <!-- اختيار اللغة -->
 <div class="language-switch">
    <button id="lang-ar" class="active">عربي</button>
    <button id="lang-en">English</button>
</div>
        <h2 id="categories-title">الأصناف</h2>
        <ul id="categories-list"></ul>
    </div>

    <!-- طبقة تظليل عند ظهور القائمة -->
    <div class="overlay" id="overlay"></div>
	
    <!-- رأس الصفحة -->
    <header>
        <div class="menu-text" id="menu-text">القائمة</div>
        <div class="logo">
            <img src="images/tokyo.png" alt="Tokyo Cafe Logo" width="250px" height="auto" >
        </div>
	
		
        <div class="menu-icon" id="menu-toggle">☰</div>
    </header>
<div class="search-bar">
    <input type="text" id="search-input" placeholder="ابحث هنا...">
    <div id="suggestions" class="suggestions-box"></div>
</div>
    <!-- أزرار التصنيفات -->
 <nav class="tabs">
    <div class="tabs-container" id="categories-tabs">
        <button class="tab-button active" data-category="0"><?php echo $allText; ?></button>
        <!-- ستتم إضافة الأصناف الأخرى ديناميكيًا باستخدام JavaScript -->
    </div>
</nav>
    <!-- شريط البحث -->


    <!-- شبكة المنتجات مع علامة مائية -->
<main class="product-grid" id="product-grid" dir="rtl">
   <!-- العلامة المائية -->



    <!-- سيتم تعبئة بطاقات المنتجات ديناميكيًا من قاعدة البيانات -->
</main>


   <!-- الفوتر -->
<footer>
    <!-- النص العلوي -->
  <img src="images/WhatsApp Image 2025-02-16 at 5.09.16 PM.png" width="350px"height="60px" style="margin-bottom: 20px;">
    <div style="margin-top: -30px;" class="footer-line"></div>

    <!-- شعار طوكيو -->
    <div class="footer-logo">
        <img src="images/tokyo.png" alt="Tokyo Cafe Logo">
    </div>

    <!-- قسم "CONTACT US" -->
     <div class="footer-container">
        <p class="contact-us">CONTACT US</p>
    </div>

    <!-- أيقونات التواصل الاجتماعي -->
    <div class="social-icons">
        <a href="https://www.facebook.com/profile.php?id=61570342658083"><i class="fab fa-facebook-f"></i></a>
        <a href="https://wa.me/972598610980" target="_blank">
    <i class="fab fa-whatsapp"></i>
</a>

        <a href="https://www.instagram.com/tokyo.caffeee"><i class="fab fa-instagram"></i></a>
       <a href="tel:+972598610980">
    <i class="fas fa-phone-alt"></i>
</a>

    </div>
</footer>

<script>
	
let currentLanguage = localStorage.getItem('selectedLanguage') || 'ar';
	
	
	
// تحميل الأصناف وإضافة التبويبات
fetch(`get_categories.php?lang=${currentLanguage}`)

    .then(response => response.json())
    .then(categories => {
        const categoriesTabs = document.getElementById('categories-tabs');

        categories.forEach(category => {
            const button = document.createElement('button');
            button.textContent = category.name;
            button.classList.add('tab-button');
            button.dataset.category = category.id;
            categoriesTabs.appendChild(button);
        });

        // إضافة حدث عند النقر على التبويبات
        const tabButtons = document.querySelectorAll('.tab-button');
        tabButtons.forEach(button => {
            button.addEventListener('click', function() {
                document.querySelector('.tab-button.active').classList.remove('active');
                this.classList.add('active');
                loadDrinks(this.dataset.category);
            });
        });

        // تحميل جميع المشروبات عند فتح الصفحة لأول مرة
        loadDrinks(0);
    });

// تحميل المشروبات وعرضها في الصفحة
async function loadDrinks(categoryId = 0) {
    const url = categoryId == 0 
        ? `get_all_drinks.php?lang=${currentLanguage}` 
        : `get_drinks.php?category_id=${categoryId}&lang=${currentLanguage}`;

    try {
        const response = await fetch(url);
        const drinks = await response.json();

        const drinksContainer = document.querySelector('.product-grid');
        drinksContainer.innerHTML = '<div class="watermark">TOKYO</div>';

        if (!drinks.length) {
            drinksContainer.innerHTML += `<p style="text-align:center; color:white;">لا توجد مشروبات</p>`;
            return;
        }

        // استخدام documentFragment لتسريع الإضافة إلى DOM
        const fragment = document.createDocumentFragment();

        drinks.forEach(drink => {
            const card = document.createElement('div');
            card.className = 'product-card';
            card.innerHTML = `
                <img src="${drink.image}" alt="${drink.name}" loading="lazy" width="100%" />
                <h3>${drink.name}</h3>
            `;
            card.onclick = () => window.location.href = `drink_details.php?id=${drink.id}&lang=${currentLanguage}`;
            fragment.appendChild(card);
        });

        drinksContainer.appendChild(fragment);

    } catch (err) {
        console.error('❌ خطأ أثناء تحميل المشروبات:', err);
    }
}

	
	
	// البحث مع اقتراحات مباشرة
const searchInput = document.getElementById('search-input');
const suggestionsBox = document.getElementById('suggestions');

// إظهار الاقتراحات أثناء الكتابة
searchInput.addEventListener('input', function(event) {
    const query = this.value.trim();

    if (query.length > 0) {
        fetch(`search_suggestions.php?query=${query}&lang=${currentLanguage}`)
            .then(response => response.json())
            .then(data => {
                suggestionsBox.innerHTML = ''; // مسح الاقتراحات السابقة
                suggestionsBox.style.display = 'block'; // إظهار صندوق الاقتراحات
                suggestionsBox.style.position = 'absolute'; // تأكد من أن الاقتراحات تظهر فوق كل شيء
                suggestionsBox.style.zIndex = '9999'; // زيادة `z-index` حتى تظهر فوق كل العناصر الأخرى
                suggestionsBox.style.backgroundColor = '#fff'; // جعل الخلفية بيضاء واضحة
                suggestionsBox.style.padding = '5px 0'; // تحسين المظهر

                if (data.length > 0) {
                    data.forEach((item, index) => {
                        const suggestion = document.createElement('div');
                        suggestion.textContent = item.name;
                        suggestion.style.padding = '10px';
                        suggestion.style.cursor = 'pointer';
                        suggestion.style.backgroundColor = '#fff';
                        suggestion.style.color = '#000';
                        suggestion.style.borderBottom = '1px solid #ddd';

                        // ✅ تحديث الضغط على الاقتراح
                        suggestion.addEventListener('click', function(event) {
                            event.preventDefault();
                            event.stopPropagation();
                            searchInput.value = ''; // مسح البحث بعد الاختيار
                            suggestionsBox.style.display = 'none'; // إخفاء الاقتراحات
                            console.log("🔍 البحث عن مشروب ID:", item.id); // ✅ التحقق من الـ ID
                            loadDrinkWithCategory(item.id); // جلب وعرض المشروب مع اقتراحات
                        });

                        suggestionsBox.appendChild(suggestion);
                    });
                } else {
                    const noResult = document.createElement('div');
                    noResult.textContent = 'لا توجد نتائج';
                    noResult.style.padding = '10px';
                    noResult.style.backgroundColor = '#fff';
                    noResult.style.color = '#000';
                    suggestionsBox.appendChild(noResult);
                }
            })
            .catch(error => console.error("❌ خطأ في البحث:", error));
    } else {
        suggestionsBox.style.display = 'none'; // إخفاء الاقتراحات إذا كان البحث فارغًا
    }
});

// تحميل المشروب والمشروبات من نفس الصنف
async function loadDrinkWithCategory(drinkId) {
    try {
        const response = await fetch(`get_drink_details.php?id=${drinkId}&lang=${currentLanguage}`);
        const drink = await response.json();

        const container = document.querySelector('.product-grid');
        container.innerHTML = `
            <div class="product-card" onclick="goToDrinkDetails(${drink.id})">
                <img src="${drink.image}" alt="${drink.name}" loading="lazy">
                <h3>${drink.name}</h3>
            </div>
        `;

        // جلب مشروبات من نفس الصنف
        loadCategoryDrinks(drink.category_id, drink.id);
    } catch (err) {
        console.error('❌ خطأ في تحميل تفاصيل المشروب:', err);
    }
}


// جلب مشروبات من نفس الصنف (باستثناء المشروب الحالي)
async function loadCategoryDrinks(categoryId, excludeId) {
    try {
        const response = await fetch(`get_category_drinks.php?category_id=${categoryId}&exclude_id=${excludeId}&lang=${currentLanguage}`);
        const drinks = await response.json();

        const container = document.querySelector('.product-grid');
        const fragment = document.createDocumentFragment();

        drinks.forEach(drink => {
            const card = document.createElement('div');
            card.className = 'product-card';
            card.innerHTML = `
                <img src="${drink.image}" alt="${drink.name}" loading="lazy">
                <h3>${drink.name}</h3>
            `;
            card.onclick = () => goToDrinkDetails(drink.id);
            fragment.appendChild(card);
        });

        container.appendChild(fragment);
    } catch (err) {
        console.error('❌ خطأ في تحميل مشروبات الصنف:', err);
    }
}


// وظيفة الانتقال إلى صفحة تفاصيل المشروب
function goToDrinkDetails(drinkId) {
    window.location.href = `drink_details.php?id=${drinkId}&lang=${currentLanguage}`;
}

// جلب الأصناف وعرضها في الشريط الجانبي
fetch(`get_categories.php?lang=${currentLanguage}`)

    .then(response => response.json())
    .then(categories => {
        const categoriesList = document.getElementById('categories-list');

        categories.forEach(category => {
            const li = document.createElement('li');
            li.textContent = category.name;
            li.dataset.categoryId = category.id;

            // عند النقر على صنف، عرض المشروبات الخاصة به
            li.addEventListener('click', function() {
                document.querySelectorAll('.sidebar li').forEach(item => item.classList.remove('active'));
                this.classList.add('active');

                // تمرير معرف الصنف بشكل صحيح
                const selectedCategoryId = this.dataset.categoryId;
                console.log(`تم اختيار الصنف: ${category.name}, ID: ${selectedCategoryId}`);

                // جلب المشروبات الخاصة بالصنف
                loadDrinksByCategory(selectedCategoryId);

                // إخفاء القائمة الجانبية تلقائيًا بعد اختيار الصنف
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            });

            categoriesList.appendChild(li);
        });

        // عرض جميع المشروبات افتراضيًا عند تحميل الصفحة
        loadDrinksByCategory(0);  // 0 لعرض كل المشروبات
    })
    .catch(error => {
        console.error('خطأ في جلب الأصناف:', error);
    });

// تحميل المشروبات بناءً على الصنف المختار
function loadDrinksByCategory(categoryId) {
 const url = categoryId == 0 
    ? `get_all_drinks.php?lang=${currentLanguage}` 
    : `get_drinks.php?category_id=${categoryId}&lang=${currentLanguage}`;


    console.log(`جلب المشروبات باستخدام الرابط: ${url}`);

    fetch(url)
        .then(response => response.json())
        .then(data => {
            // التحقق مما إذا كانت هناك رسالة خطأ من السيرفر
            if (data.error) {
                console.error('خطأ من السيرفر:', data.error);
                document.getElementById('product-grid').innerHTML = `<p style="color: red; text-align: center;">${data.error}</p>`;
                return;
            }

            const productGrid = document.getElementById('product-grid');
            productGrid.innerHTML = '<div class="watermark">TOKYO</div>';

            if (data.length === 0) {
                productGrid.innerHTML += '<p style="color: white; text-align: center;">لا توجد مشروبات لهذا الصنف.</p>';
            }

            data.forEach(drink => {
                const productCard = document.createElement('div');
                productCard.classList.add('product-card');
                productCard.innerHTML = `
                    <img src="${drink.image}" alt="${drink.name}" >
                    <h3>${drink.name}</h3>
                 
                `;

                productCard.addEventListener('click', () => {
                    window.location.href = `drink_details.php?id=${drink.id}&lang=${currentLanguage}`;
                });

                productGrid.appendChild(productCard);
            });
        })
        .catch(error => {
            console.error('خطأ في جلب المشروبات:', error);
            document.getElementById('product-grid').innerHTML = `<p style="color: red; text-align: center;">خطأ في تحميل المشروبات.</p>`;
        });
}


	// عناصر التحكم في القائمة
const menuToggle = document.getElementById('menu-toggle');
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');

// إظهار القائمة عند الضغط على زر MENU
menuToggle.addEventListener('click', () => {
    sidebar.classList.add('active');
    overlay.classList.add('active');
});

// إخفاء القائمة عند الضغط على الطبقة الخارجية (overlay)
overlay.addEventListener('click', () => {
    sidebar.classList.remove('active');
    overlay.classList.remove('active');
});
	
	
	
	
	// تحديث زر اللغة عند التحميل
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById("lang-ar").classList.toggle("active", currentLanguage === 'ar');
    document.getElementById("lang-en").classList.toggle("active", currentLanguage === 'en');
    loadCategories(); 
	
	location.reload(); 
	// تحميل التصنيفات بناءً على اللغة المخزنة
});
	
	
// تحديث اللغة عند النقر على الزر
document.getElementById("lang-ar").addEventListener("click", function () {
    currentLanguage = 'ar';
    localStorage.setItem('selectedLanguage', 'ar'); // حفظ اللغة في التخزين المحلي
    document.getElementById("lang-ar").classList.add("active");
    document.getElementById("lang-en").classList.remove("active");
   // loadCategories();
	location.reload(); 
	
	// تحديث التصنيفات
});

document.getElementById("lang-en").addEventListener("click", function () {
    currentLanguage = 'en';
    localStorage.setItem('selectedLanguage', 'en'); // حفظ اللغة في التخزين المحلي
    document.getElementById("lang-en").classList.add("active");
    document.getElementById("lang-ar").classList.remove("active");
   // loadCategories(); 
	location.reload(); 
	
	// تحديث التصنيفات
});

	
	
	// تعريف النصوص للغات المختلفة
// تعريف النصوص للغات المختلفة
const translations = {
    ar: {
        all: "الكل",
        categories: "الأصناف",
        menu: "القائمة"
    },
    en: {
        all: "All",
        categories: "Categories",
        menu: "Menu"
    }
};

// دالة لتحديث زر "الكل" عند تغيير اللغة
function updateAllButtonText() {
    document.querySelector('.tab-button.active').textContent = translations[currentLanguage];
}

// استدعاء الدالة عند تحميل الصفحة
document.addEventListener("DOMContentLoaded", updateAllButtonText);

// تحديث النص عند تغيير اللغة
document.getElementById("lang-ar").addEventListener("click", function () {
    currentLanguage = 'ar';
    updateAllButtonText();
});

document.getElementById("lang-en").addEventListener("click", function () {
    currentLanguage = 'en';
    updateAllButtonText();
});
	
	
	
	// دالة لتحديث النصوص بناءً على اللغة المختارة
function updateTextTranslations() {
    document.getElementById("categories-title").textContent = translations[currentLanguage].categories;
    document.getElementById("menu-text").textContent = translations[currentLanguage].menu;

    // تحديث زر "الكل"
    const allButton = document.querySelector('.tab-button[data-category="0"]');
    if (allButton) {
        allButton.textContent = translations[currentLanguage].all;
    }
}

// استدعاء الدالة عند تحميل الصفحة
document.addEventListener("DOMContentLoaded", updateTextTranslations);

// تحديث النصوص عند تغيير اللغة
document.getElementById("lang-ar").addEventListener("click", function () {
    currentLanguage = 'ar';
    localStorage.setItem('selectedLanguage', 'ar'); // حفظ اللغة المختارة في التخزين المحلي
    updateTextTranslations();
});

document.getElementById("lang-en").addEventListener("click", function () {
    currentLanguage = 'en';
    localStorage.setItem('selectedLanguage', 'en'); // حفظ اللغة المختارة في التخزين المحلي
    updateTextTranslations();
	
});
	
	
	
	
	
	
	
	
	
	
	
	
	



	

function updateDirection() {
    const contactUs = document.querySelector('.contact-us');

    if (currentLanguage === 'ar') {
        document.documentElement.setAttribute('dir', 'rtl');
        document.documentElement.setAttribute('lang', 'ar');
        contactUs.style.right = "20px";  // تحريك النص إلى اليمين
        contactUs.style.left = "auto";
        contactUs.style.textAlign = "right";
        contactUs.textContent = "تواصل معنا"; // تغيير النص للعربية
    } else {
        document.documentElement.setAttribute('dir', 'ltr');
        document.documentElement.setAttribute('lang', 'en');
        contactUs.style.left = "20px";  // تحريك النص إلى اليسار
        contactUs.style.right = "auto";
        contactUs.style.textAlign = "left";
        contactUs.textContent = "CONTACT US"; // تغيير النص للإنجليزية
    }
}



	
	

	// تحديث اللغة عند الضغط على زر التبديل
document.getElementById("lang-ar").addEventListener("click", function () {
    currentLanguage = 'ar';
    localStorage.setItem('selectedLanguage', 'ar');
    updateDirection();
});

document.getElementById("lang-en").addEventListener("click", function () {
    currentLanguage = 'en';
    localStorage.setItem('selectedLanguage', 'en');
    updateDirection();
});

// تطبيق الاتجاه عند تحميل الصفحة
document.addEventListener("DOMContentLoaded", function () {
    updateDirection();
});
	
	
	
	
	
	

	</script>
</body>
</html>
