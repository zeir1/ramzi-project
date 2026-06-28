<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>استعلام عن جهازك | عالم الصيانة</title>

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">

<style>

body{
    font-family:'Tajawal',sans-serif;
    background:#F5F1E8;
}

.gradient-bg{
    background:linear-gradient(135deg,#0F3D6E,#2563EB);
}

.card-hover{
    transition:.3s;
}

.card-hover:hover{
    transform:translateY(-6px);
    box-shadow:0 20px 40px rgba(0,0,0,.12);
}

</style>

</head>

<body class="text-gray-800">

<!-- ================= HEADER ================= -->

<header class="bg-white shadow-md sticky top-0 z-50">

<div class="container mx-auto flex justify-between items-center px-6 py-4">

    <!-- الشعار -->
    <div class="flex items-center gap-3">

        <img src="/images/logo.jpg"
             class="w-14 h-14 rounded-full object-cover border-2 border-blue-100">

        <div>

            <h1 class="font-black text-2xl text-blue-900">
                عالم الصيانة
            </h1>

            <p class="text-sm text-gray-500">
                صيانة إلكترونيات وطاقة شمسية
            </p>

        </div>

    </div>

    <!-- زر القائمة -->
    <button id="menu-btn"
            class="text-3xl text-blue-900 hover:text-blue-700 transition">

        ☰

    </button>

</div>

</header>

<!-- ================= SIDEBAR ================= -->

<div id="sidebar"
class="fixed top-0 right-0 w-72 h-full bg-blue-950 text-white shadow-2xl z-50 transform translate-x-full transition-transform duration-300">

<div class="p-6">

    <div class="flex justify-between items-center mb-10">

        <h2 class="text-2xl font-bold">
            القائمة
        </h2>

        <button id="close-btn"
                class="text-3xl hover:text-red-400 transition">

            ✕

        </button>

    </div>

    <ul class="space-y-5 text-lg">

        <li>

            <a href="/"
            class="flex items-center gap-3 border-b border-blue-800 pb-3 hover:pr-2 transition-all">

                🏠 الرئيسية

            </a>

        </li>

        <li>

            <a href="/services"
            class="flex items-center gap-3 border-b border-blue-800 pb-3 hover:pr-2 transition-all">

                ⚙️ خدماتنا

            </a>

        </li>

        <li>

            <a href="/devices"
            class="flex items-center gap-3 border-b border-blue-800 pb-3 hover:pr-2 transition-all">

                🔍 استعلام عن جهاز

            </a>

        </li>

        <li>

            <a href="/location"
            class="flex items-center gap-3 border-b border-blue-800 pb-3 hover:pr-2 transition-all">

                📍 موقعنا

            </a>

        </li>

    </ul>

</div>

</div>

<!-- ================= HERO ================= -->

<section class="gradient-bg text-white py-24">

<div class="container mx-auto px-6">

    <div class="grid md:grid-cols-2 gap-14 items-center">

        <!-- النص -->
        <div>

            <h2 class="text-5xl font-black leading-tight mb-6">

                تتبع حالة جهازك بسهولة

            </h2>

            <p class="text-xl text-blue-100 leading-loose mb-8">

                يمكنك الآن الاستعلام عن حالة الصيانة الخاصة بجهازك
                عبر رقم الكرت ومعرفة تفاصيل الإصلاح والتكلفة
                وحالة الإنجاز بشكل مباشر.

            </p>

            <button id="openModal"
            class="bg-white text-blue-900 px-10 py-4 rounded-2xl text-xl font-bold hover:bg-blue-100 transition shadow-xl">

                🔍 بدء الاستعلام

            </button>

        </div>

        <!-- الصورة -->
        <div>

            <img src="/images/search-device.png"
                 class="rounded-3xl shadow-2xl card-hover">

        </div>

    </div>

</div>

</section>

<!-- ================= FEATURES ================= -->

<section class="py-24">

<div class="container mx-auto px-6">

    <div class="text-center mb-16">

        <h2 class="text-4xl font-black text-blue-900 mb-4">

            ماذا يوفر لك النظام؟

        </h2>

        <p class="text-gray-600 text-lg">

            متابعة دقيقة لحالة الجهاز أثناء الصيانة

        </p>

    </div>

    <div class="grid md:grid-cols-3 gap-8">

        <!-- كرت -->
        <div class="bg-white rounded-3xl p-8 shadow-lg card-hover">

            <div class="text-5xl mb-5">
                📦
            </div>

            <h3 class="text-2xl font-bold text-blue-900 mb-4">

                تتبع مباشر

            </h3>

            <p class="text-gray-700 leading-loose">

                معرفة حالة الجهاز الحالية
                وهل هو تحت الفحص أو الإصلاح
                أو جاهز للتسليم.

            </p>

        </div>

        <!-- كرت -->
        <div class="bg-white rounded-3xl p-8 shadow-lg card-hover">

            <div class="text-5xl mb-5">
                💰
            </div>

            <h3 class="text-2xl font-bold text-blue-900 mb-4">

                عرض التكلفة

            </h3>

            <p class="text-gray-700 leading-loose">

                معرفة تكلفة الإصلاح
                والتفاصيل الخاصة بالجهاز
                قبل الاستلام.

            </p>

        </div>

        <!-- كرت -->
        <div class="bg-white rounded-3xl p-8 shadow-lg card-hover">

            <div class="text-5xl mb-5">
                ⚡
            </div>

            <h3 class="text-2xl font-bold text-blue-900 mb-4">

                سرعة وسهولة

            </h3>

            <p class="text-gray-700 leading-loose">

                كل ما تحتاجه هو رقم الكرت
                للوصول إلى بيانات جهازك
                خلال ثوانٍ.

            </p>

        </div>

    </div>

</div>

</section>

<!-- ================= MODAL ================= -->

<div id="modal"
class="fixed inset-0 hidden items-center justify-center bg-blue-950/70 backdrop-blur-sm z-50 p-4">

<div class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-8 relative">

    <!-- زر الإغلاق -->
    <button id="closeModal"
            class="absolute top-4 left-4 text-2xl text-gray-400 hover:text-red-500 transition">

        ✕

    </button>

    <div class="text-center mb-8">

        <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">

            <span class="text-4xl">
                📱
            </span>

        </div>

        <h2 class="text-3xl font-black text-blue-900 mb-2">

            استعلام عن جهاز

        </h2>

        <p class="text-gray-500">

            أدخل رقم الكرت لمعرفة حالة الجهاز

        </p>

    </div>

    <!-- الإدخال -->
    <input type="text"
           id="deviceNumber"
           placeholder="أدخل رقم الكرت"
           class="w-full border-2 border-gray-200 rounded-2xl p-4 text-lg mb-5 focus:border-blue-500 outline-none">

    <!-- زر البحث -->
    <button type="button"
            id="searchBtn"
            class="w-full bg-blue-700 hover:bg-blue-800 text-white py-4 rounded-2xl text-xl font-bold transition">

        بحث الآن

    </button>

    <!-- النتيجة -->
    <div id="resultBox"
    class="hidden mt-6 rounded-2xl p-4">

    </div>

</div>

</div>

<!-- ================= FOOTER ================= -->

<footer class="bg-blue-950 text-white mt-20 py-10">

<div class="container mx-auto px-6">

<div class="grid md:grid-cols-3 gap-10 items-center">

    <!-- الموقع -->
    <div>

        <h3 class="font-bold text-xl mb-4">

            📍 الموقع

        </h3>

        <p class="text-gray-300 leading-loose">

            المطار - شارع الويتات
            <br>
            أمام ترند مول للتخفيضات

        </p>

        <a href="/location"
        class="inline-block mt-4 bg-blue-700 hover:bg-blue-600 px-5 py-2 rounded-xl transition">

            فتح الخريطة

        </a>

    </div>

    <!-- الوسط -->
    <div class="text-center">

        <h2 class="text-3xl font-black mb-3">

            عالم الصيانة

        </h2>

        <p class="text-gray-300">

            صيانة إلكترونيات وطاقة شمسية

        </p>

        <div class="flex justify-center gap-4 mt-5 text-2xl">

            <a href="#" class="hover:scale-110 transition">
                📘
            </a>

            <a href="#" class="hover:scale-110 transition">
                📷
            </a>

            <a href="#" class="hover:scale-110 transition">
                📺
            </a>

            <a href="#" class="hover:scale-110 transition">
                📱
            </a>

        </div>

    </div>

    <!-- اليسار -->
    <div class="text-left text-sm text-gray-400 leading-loose">

        <p>

            تطوير: عبدالعزيز

        </p>

        <p>

            جميع الحقوق محفوظة © 2026

        </p>

    </div>

</div>

</div>

</footer>

<!-- ================= JAVASCRIPT ================= -->

<script>

document.addEventListener('DOMContentLoaded', () => {

    // القائمة الجانبية
    const menuBtn = document.getElementById('menu-btn');
    const closeBtn = document.getElementById('close-btn');
    const sidebar = document.getElementById('sidebar');

    menuBtn.addEventListener('click', () => {
        sidebar.classList.remove('translate-x-full');
    });

    closeBtn.addEventListener('click', () => {
        sidebar.classList.add('translate-x-full');
    });

    // المودال
    const modal = document.getElementById('modal');
    const openModal = document.getElementById('openModal');
    const closeModal = document.getElementById('closeModal');

    openModal.addEventListener('click', () => {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    });

    closeModal.addEventListener('click', () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    });

    // البحث
    const searchBtn = document.getElementById('searchBtn');
    const resultBox = document.getElementById('resultBox');

    searchBtn.addEventListener('click', async (e) => {

        e.preventDefault();

        const deviceNumber =
        document.getElementById('deviceNumber').value;

        const response = await fetch('/device/search', {

            method:'POST',

            headers:{
                'Content-Type':'application/json',
                'X-CSRF-TOKEN':'{{ csrf_token() }}'
            },

            body:JSON.stringify({
                ticket_number:deviceNumber
            })

        });

        const data = await response.json();

        resultBox.classList.remove('hidden');

        // نجاح
        if(data.success){

            resultBox.innerHTML = `

            <div class="bg-green-50 border border-green-200 rounded-2xl p-5 text-right space-y-3">

                <div>
                    <span class="font-bold text-blue-700">
                        اسم العميل:
                    </span>

                    ${data.customer_name}
                </div>

                <div>
                    <span class="font-bold text-blue-700">
                        الجهاز:
                    </span>

                    ${data.device_name}
                </div>

                <div>
                    <span class="font-bold text-blue-700">
                        العطل:
                    </span>

                    ${data.problem}
                </div>

                <div>
                    <span class="font-bold text-blue-700">
                        الحالة:
                    </span>

                    ${data.status}
                </div>

                <div>
                    <span class="font-bold text-blue-700">
                        التكلفة:
                    </span>

                    ${data.cost ?? 'غير محدد'}
                </div>

                <div>
                    <span class="font-bold text-blue-700">
                        الهاتف:
                    </span>

                    ${data.phone}
                </div>

                <div>
                    <span class="font-bold text-blue-700">
                        تاريخ الاستلام:
                    </span>

                    ${data.receive_date}
                </div>

            </div>

            `;

        }else{

            resultBox.innerHTML = `

            <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4 text-center">

                ⚠️ لم يتم العثور على الجهاز

            </div>

            `;
        }

    });

});

</script>

</body>
</html>