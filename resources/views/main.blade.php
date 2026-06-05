<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>موقعنا - عالم الصيانة</title>

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">

<style>

body{
    font-family:'Tajawal',sans-serif;
    background:#F5F1E8;
}

.gradient{
    background:linear-gradient(135deg,#0F3D6E,#2563EB);
}

.card{
    transition:.3s;
}

.card:hover{
    transform:translateY(-6px);
    box-shadow:0 20px 40px rgba(0,0,0,.12);
}

</style>

</head>

<body>

<!-- HEADER -->

<header class="bg-white shadow-md sticky top-0 z-50">

<div class="container mx-auto px-6 py-4 flex justify-between items-center">

    <!-- الشعار -->

    <div class="flex items-center gap-3">

        <img src="/images/logo.jpg"
             class="w-14 h-14 rounded-full object-cover">

        <div>

            <h1 class="font-black text-2xl text-blue-900">
                عالم الصيانة
            </h1>

            <p class="text-sm text-gray-500">
                صيانة إلكترونيات وطاقة شمسية
            </p>

        </div>

    </div>

    <!-- القائمة -->

    <nav class="hidden md:flex items-center gap-8 text-lg font-bold">

        <a href="/"
           class="text-blue-900 hover:text-blue-600 transition">
            الرئيسية
        </a>

        <a href="/services"
           class="text-blue-900 hover:text-blue-600 transition">
            خدماتنا
        </a>

        <a href="/devices"
           class="text-blue-900 hover:text-blue-600 transition">
            استعلام
        </a>

        <a href="/location"
           class="text-blue-600">
            موقعنا
        </a>

    </nav>

</div>

</header>

<!-- HERO -->

<section class="gradient text-white py-24 text-center">

<div class="container mx-auto px-6">

    <h2 class="text-5xl md:text-6xl font-black mb-6">

        موقع مركز عالم الصيانة

    </h2>

    <p class="text-xl text-blue-100 max-w-3xl mx-auto leading-loose">

        يسعدنا استقبالكم في مركز عالم الصيانة لجميع خدمات
        الإلكترونيات والطاقة الشمسية والهواتف والسيرفرات.

    </p>

</div>

</section>

<!-- LOCATION INFO -->

<section class="py-24">

<div class="container mx-auto px-6">

<div class="grid md:grid-cols-2 gap-16 items-center">

    <!-- الخريطة -->

    <div class="bg-white p-5 rounded-3xl shadow-2xl">

        <iframe
            src="https://www.google.com/maps?q=15.4774236,44.2317295&hl=ar&z=18&output=embed"
            width="100%"
            height="450"
            style="border:0;border-radius:20px;"
            allowfullscreen=""
            loading="lazy">
        </iframe>

    </div>

    <!-- المعلومات -->

    <div>

        <h3 class="text-4xl font-black text-blue-900 mb-8">

            معلومات الموقع

        </h3>

        <div class="space-y-6 text-xl text-gray-700 leading-loose">

            <div class="bg-white rounded-2xl p-5 shadow card">

                <h4 class="font-bold text-blue-800 mb-2">
                    📍 العنوان
                </h4>

                <p>
                    صنعاء - شارع المطار -الويتات - بجانب السوق أمام الشارع مباشره
                </p>

            </div>

            <div class="bg-white rounded-2xl p-5 shadow card">

                <h4 class="font-bold text-blue-800 mb-2">
                    📞 أرقام التواصل
                </h4>

                <p>
                    غير مدرج
                </p>
                <P>
                771168946
                </P>
            </div>

            <div class="bg-white rounded-2xl p-5 shadow card">

                <h4 class="font-bold text-blue-800 mb-2">
                    🕒 أوقات العمل
                </h4>

                <p>
                    يومياً من 8 صباحاً حتى 10 مساءً
                </p>

            </div>

            <div class="bg-white rounded-2xl p-5 shadow card">

                <h4 class="font-bold text-blue-800 mb-2">
                    ⚡ خدماتنا
                </h4>

                <p>
                    صيانة إلكترونيات — طاقة شمسية — محولات — شاشات —
                    هواتف — ام بثري  —استشارات تقنية
                </p>

            </div>

        </div>

    </div>

</div>

</div>

</section>

<!-- مميزات -->

<section class="bg-white py-24">

<div class="container mx-auto px-6">

<h2 class="text-5xl font-black text-center text-blue-900 mb-16">

لماذا نحن ؟

</h2>

<div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">

    <div class="card bg-[#F5F1E8] rounded-3xl p-8 text-center">

        <div class="text-5xl mb-5">
            🛠️
        </div>

        <h3 class="font-black text-2xl text-blue-900 mb-4">
            خبرة عالية
        </h3>

        <p class="text-gray-700">
            خبرة واسعة في الصيانة والإصلاح الاحترافي.
        </p>

    </div>

    <div class="card bg-[#F5F1E8] rounded-3xl p-8 text-center">

        <div class="text-5xl mb-5">
            ⚡
        </div>

        <h3 class="font-black text-2xl text-blue-900 mb-4">
            سرعة الإنجاز
        </h3>

        <p class="text-gray-700">
            تنفيذ الأعمال بأسرع وقت ممكن.
        </p>

    </div>

    <div class="card bg-[#F5F1E8] rounded-3xl p-8 text-center">

        <div class="text-5xl mb-5">
            🔒
        </div>

        <h3 class="font-black text-2xl text-blue-900 mb-4">
            ضمان الخدمة
        </h3>

        <p class="text-gray-700">
            تقديم ضمان على أغلب أعمال الصيانة.
        </p>

    </div>

    <div class="card bg-[#F5F1E8] rounded-3xl p-8 text-center">

        <div class="text-5xl mb-5">
            💻
        </div>

        <h3 class="font-black text-2xl text-blue-900 mb-4">
            أحدث الأجهزة
        </h3>

        <p class="text-gray-700">
            استخدام معدات حديثة للفحص والصيانة.
        </p>

    </div>

</div>

</div>

</section>

<!-- FOOTER -->

<footer class="bg-blue-950 text-white py-10">

<div class="container mx-auto px-6">

<div class="flex flex-col md:flex-row justify-between items-center gap-6">

    <!-- اليمين -->

    <div class="text-center md:text-right">

        <h3 class="text-2xl font-black mb-2">
            عالم الصيانة
        </h3>

        <p class="text-gray-300">
            صيانة إلكترونيات وطاقة شمسية
        </p>

    </div>

    <!-- الوسط -->

    <div class="flex gap-5 text-3xl">

        <a href="#" class="hover:scale-110 transition">
            📘
        </a>

        <a href="#" class="hover:scale-110 transition">
            📷
        </a>

        <a href="#" class="hover:scale-110 transition">
            ▶️
        </a>

        <a href="tel:780345828"
           class="hover:scale-110 transition">
            📞
        </a>

    </div>

    <!-- اليسار -->

    <div class="text-center md:text-left text-sm text-gray-400">



    
       <p>
    تطوير:
    <a href="https://facebook.com/"
       target="_blank"
       class="text-blue-400 hover:text-blue-300 underline">

        عبدالعزيز

    </a>
</p>



        <p class="mt-2">
            جميع الحقوق محفوظة © 2026
        </p>

    </div>

</div>

</div>

</footer>

</body>
</html>