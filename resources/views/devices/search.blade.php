<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>استعلام عن الجهاز</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-10">

<div class="max-w-xl mx-auto bg-white p-8 rounded-2xl shadow">

    <h1 class="text-2xl font-bold mb-6 text-center text-blue-900">
        استعلام عن حالة الجهاز
    </h1>

    <form method="GET" action="/devices">

        <input
            type="text"
            name="ticket_number"
            placeholder="أدخل رقم الكرت"
            class="w-full border p-4 rounded-xl mb-4"
            required
        >

        <button class="w-full bg-blue-600 text-white p-4 rounded-xl">
            بحث
        </button>

    </form>

    @if(isset($device))

        @if($device)

            <div class="mt-6 p-4 bg-green-100 rounded-xl">

                <p><b>اسم العميل:</b> {{ $device->customer_name }}</p>
                <p><b>الجهاز:</b> {{ $device->device_name }}</p>
                <p><b>العطل:</b> {{ $device->problem }}</p>
                <p><b>الحالة:</b> {{ $device->status }}</p>
                <p><b>التكلفة:</b> {{ $device->cost ?? 'غير محدد' }}</p>

            </div>

        @else

            <div class="mt-6 p-4 bg-red-100 text-red-700 rounded-xl">
                هذا الرقم غير موجود أو غير مسجل
            </div>

        @endif

    @endif

</div>

</body>
</html>