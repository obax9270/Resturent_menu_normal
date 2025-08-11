<?php 
$language = isset($_GET['lang']) ? $_GET['lang'] : 'ar';
$direction = ($language == 'ar') ? 'rtl' : 'ltr';

?>



<!DOCTYPE html>
<html  lang="<?php echo $language; ?>" dir="<?php echo $direction; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل المشروب</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

   <style> 
/* عند استخدام اللغة العربية (rtl) */
[dir="rtl"] .footer-container {
    display: flex;
    justify-content: flex-end !important; /* تحريك النص إلى اليمين */
    text-align: right !important;
}

/* عند استخدام اللغة الإنجليزية (ltr) */
[dir="ltr"] .footer-container {
    display: flex;
    justify-content: flex-start !important; /* تحريك النص إلى اليسار */
    text-align: left !important;
}

/* التأكد من أن "CONTACT US" يتحرك مع الاتجاه */
[dir="rtl"] .contact-us {
    text-align: right !important;
    margin-right: 20px !important;
    margin-left: auto !important;
}

[dir="ltr"] .contact-us {
    text-align: left !important;
    margin-left: 20px !important;
    margin-right: auto !important;
}


/* توحيد تحكم المحاذاة */
.align-right {
    justify-content: flex-end !important;
    text-align: right !important;
}

.align-left {
    justify-content: flex-start !important;
    text-align: left !important;
}

/* تطبيق المحاذاة على العناوين */
.text-right {
    text-align: right !important;
}

.text-left {
    text-align: left !important;
}



	
	* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Cairo', sans-serif;
}

body {
    background-color: #000;
    color: #fff;
    text-align: center;
    padding: 10px;
}

/* رأس الصفحة */
header .logo img {
    height: 50px;

    margin-bottom: 20px;
}
	   .drink-image {
    width: 100vw; /* عرض كامل للشاشة */
    max-width: 100%; /* التأكد من أنها لا تتجاوز الحدود */
    margin-left: 0;
    margin-right: 0;
    border-radius: 0; /* إزالة الحواف المستديرة إن وجدت */
}

/* تفاصيل المشروب */
.drink-details {
   
    border-radius: 15px;
    padding: 20px;
    margin-bottom: 20px;
    position: relative;
}

.drink-image img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 15px;
}

#drink-name {
    font-size: 24px;
    margin: 15px 0;
}

/* خيارات الأحجام */
/* خيارات الأحجام */
/* تنسيق خيارات الأحجام */
.size-options {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-top: 20px;
    width: 60%;
    margin-left: auto;
    margin-right: auto;
    position: relative;
}

/* تنسيق كل خيار حجم */
.size-option {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    background-color: transparent;
    padding: 10px 0;
    font-size: 18px;
    font-weight: bold;
    color: white;
    position: relative;
}

/* الخط الفاصل بين الأحجام */
.size-options::before {
    content: "";
    position: absolute;
    left: 50%;
    top: 0;
    bottom: 0;
    width: 1px;
    background: rgba(255, 255, 255, 0.5);
    transform: translateX(-50%);
}

/* توحيد المسافات بين الحجم والسعر */
.size-option span {
    width: 50%;
    text-align: center;
}

/* جعل الأحجام على اليسار والأسعار على اليمين مع مسافة أكبر */
.size-option .size-label {
    text-align: right;
    order: 1;
    padding-right: 20px; /* زيادة المسافة من اليمين */
}

.size-option .size-price {
    text-align: left;
    order: 2;
    padding-left: 20px; /* زيادة المسافة من اليسار */
}

/* قسم المشروبات المقترحة */
.suggested-drinks h3 {
    font-size: 20px;
    margin-bottom: 10px;
	text-align: start;
}

.suggested-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    padding: 10px;
}

.product-card {
    background-color: #fff;
    color: #000;
    border-radius: 10px;
    
    text-align: center;
}

.product-card img {
    width: 100%;
    height: 100px;
    object-fit: cover;
    border-radius: 10px;
}

.product-card h4 {
    margin: 10px 0;
}

.product-card p {
    color: #d40000;
    font-weight: bold;
}
	   
	   
	   .back-button {
    position: absolute;
    left: 10px; /* محاذاة الزر إلى اليسار */
    top: 5%;
    transform: translateY(-50%);
    font-size: 24px;
    color: white;
    cursor: pointer;
    z-index: 1000;
    padding: 5px 10px;
    transition: color 0.3s ease, transform 0.2s ease;
}

.back-button:hover {
    color: #d40000; /* تغيير اللون عند التحويم */
    transform: translateY(-50%) scale(1.1); /* تكبير بسيط عند التحويم */
}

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
			
.social-icons {
    display: flex;
    justify-content: center;
    gap: 40px;
    margin: 10px 0;
}
.social-icons a {
    margin: 0 15px; /* يضيف مسافة 20px من اليمين واليسار لكل أيقونة */
    color: white;
    font-size: 35px;
    transition: transform 0.3s ease, color 0.3s ease;
}

.social-icons a:hover {
    transform: scale(1.1);  /* تكبير الأيقونات عند التمرير */
    color: #d40000;  /* تغيير اللون عند التمرير */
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
	width: 120px;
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
	   
	   
	   /* زر الصفحة الرئيسية */
.home-button {
    position: absolute;
    right: 10px; /* زر الصفحة الرئيسية على اليمين */
    top: 5%;
    transform: translateY(-50%);
    font-size: 24px;
    color: white;
    text-decoration: none;
    z-index: 1000;
    padding: 5px 10px;
    transition: color 0.3s ease, transform 0.2s ease;
}

.home-button:hover {
    color: #d40000;
    transform: translateY(-50%) scale(1.1);
}

	
	</style>
</head>
<body>
	<!-- العلامة المائية -->
<div class="watermark">
    <img src="images/tokyo.png" alt="Tokyo Cafe Logo">
</div>

    <header>
		 <div class="back-button" onclick="goBack()">
        <i class="fas fa-arrow-left"></i>
    </div>
        <div class="logo">
            <img src="images/tokyo.png" alt="Tokyo Cafe Logo">
        </div>
		
		   <a href="index.php" class="home-button">
        <i class="fas fa-home"></i>
    </a>
    </header>

    <!-- تفاصيل المشروب -->
    
        <div class="drink-image">
            <img id="drink-img" src="" alt="مشروب">
        </div>
        <h2 id="drink-name"></h2>

        <!-- خيارات الأحجام -->
        <div class="size-options">
            <div class="size-option">
                <span>صغير</span>
                <span id="small-price"></span>
            </div>
            <div class="size-option">
                <span>كبير</span>
                <span id="large-price"></span>
            </div>
        </div>
    

    <!-- قسم المشروبات المقترحة -->
    <section class="suggested-drinks">
      <h3 id="suggested-title" class="dynamic-text">Suggested</h3>
        <div class="suggested-grid" id="suggested-drinks"></div>
		
		
	
    </section>

	
	<footer>
    <!-- النص العلوي -->
  <img src="images/WhatsApp Image 2025-02-16 at 5.09.16 PM.png" width="350px"height="60px" style="margin-bottom: 20px;">
    <div style="margin-top: -30px;" class="footer-line"></div>

    <!-- شعار طوكيو -->
    <div class="footer-logo">
        <img src="images/tokyo.png" alt="Tokyo Cafe Logo">
    </div>

    <!-- قسم "CONTACT US" -->
   
    <div class="footer-container" dir="<?php echo $direction; ?>" style="width: 100%">
            <p class="contact-us" dir="<?php echo $direction; ?>"><?php echo ($language == 'ar') ? 'تواصل معنا' : 'CONTACT US'; ?></p>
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
		
		
	
// الحصول على معرف المشروب واللغة من الرابط
const urlParams = new URLSearchParams(window.location.search);
const drinkId = urlParams.get('id');
const currentLanguage = urlParams.get('lang') || 'ar'; // افتراضيًا 'ar' إذا لم تكن محددة

// تحميل تفاصيل المشروب بناءً على اللغة
fetch(`get_drink_details.php?id=${drinkId}&lang=${currentLanguage}`)
    .then(response => response.json())
    .then(drink => {
        document.getElementById('drink-img').src = drink.image;
        document.getElementById('drink-name').textContent = drink.name;

        const sizeOptionsContainer = document.querySelector('.size-options');
        sizeOptionsContainer.innerHTML = '';

        // ✅ جلب جميع الأحجام المخزنة في قاعدة البيانات وعرضها ديناميكيًا
        if (drink.sizes && drink.sizes.length > 0) {
            drink.sizes.forEach(size => {
                const sizeOption = document.createElement('div');
                sizeOption.classList.add('size-option');
                sizeOption.innerHTML = `
                    <span class="size-label">${size.size_name}</span>
                    <span class="size-price">${parseFloat(size.price).toFixed(2)}</span>
                `;
                sizeOptionsContainer.appendChild(sizeOption);
            });
        } else {
            sizeOptionsContainer.innerHTML = `<p style="color: gray; text-align: center;">
                ${currentLanguage === 'ar' ? 'لا توجد أحجام متاحة لهذا المشروب.' : 'No available sizes for this drink.'}
            </p>`;
        }

        loadSuggestedDrinks(drink.category_id, drink.id);
    })
    .catch(error => {
        console.error('تفاصيل الخطأ:', error);
        document.body.innerHTML = `<p style="color: red; text-align: center;">
            ${currentLanguage === 'ar' ? 'حدث خطأ أثناء تحميل تفاصيل المشروب' : 'An error occurred while loading drink details'}: ${error.message}
        </p>`;
    });


// تحميل المشروبات المقترحة بناءً على اللغة
function loadSuggestedDrinks(categoryId, currentDrinkId) {
    fetch(`get_suggested_drinks.php?category_id=${categoryId}&exclude_id=${currentDrinkId}&lang=${currentLanguage}`)
        .then(response => response.json())
        .then(drinks => {
            const suggestedContainer = document.getElementById('suggested-drinks');
            suggestedContainer.innerHTML = '';

            drinks.forEach(drink => {
                const drinkCard = document.createElement('div');
                drinkCard.classList.add('product-card');
                drinkCard.innerHTML = `
                    <img src="${drink.image}" alt="${drink.name}">
                    <h4>${drink.name}</h4>
                `;
                drinkCard.addEventListener('click', () => {
                    window.location.href = `drink_details.php?id=${drink.id}&lang=${currentLanguage}`;
                });

                suggestedContainer.appendChild(drinkCard);
            });
        });
}

// زر الرجوع
function goBack() {
    window.history.back();
}

		const translations = {
    ar: {
  
        suggested: "المقترح"
    },
    en: {
      
     
   
        suggested: "Suggested"
    }
};

		// تحديث جميع النصوص بناءً على اللغة المختارة
function updateTextTranslations() {

    document.getElementById("suggested-title").textContent = translations[currentLanguage].suggested; // تحديث "المقترح"
}

// استدعاء الدالة عند تحميل الصفحة
document.addEventListener("DOMContentLoaded", updateTextTranslations);

// تحديث النصوص عند تغيير اللغة
document.getElementById("lang-ar").addEventListener("click", function () {
    currentLanguage = 'ar';
    localStorage.setItem('selectedLanguage', 'ar'); // حفظ اللغة المختارة
    updateTextTranslations();
});

document.getElementById("lang-en").addEventListener("click", function () {
    currentLanguage = 'en';
    localStorage.setItem('selectedLanguage', 'en'); // حفظ اللغة المختارة
    updateTextTranslations();
});

	

		
		document.addEventListener("DOMContentLoaded", function () {
    updateDirection();
});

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

		

	</script>
</body>
</html>
