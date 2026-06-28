<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>تعديل الجهاز</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-10">

<div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-lg">

    <h1 class="text-3xl font-bold text-blue-900 mb-8">
        تعديل بيانات الجهاز
    </h1>

    <form method="POST"
          action="/admin/devices/{{ $device->id }}">

        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 gap-6">

            <input
                type="text"
                name="ticket_number"
                value="{{ $device->ticket_number }}"
                class="border p-4 rounded-xl">

            <input
                type="text"
                name="customer_name"
                value="{{ $device->customer_name }}"
                class="border p-4 rounded-xl">

            <input
                type="text"
                name="phone"
                value="{{ $device->phone }}"
                class="border p-4 rounded-xl">

            <input
                type="date"
                name="receive_date"
                value="{{ $device->receive_date }}"
                class="border p-4 rounded-xl">

            <input
                type="text"
                name="device_name"
                value="{{ $device->device_name }}"
                class="border p-4 rounded-xl">

            <input
                type="text"
                name="problem"
                value="{{ $device->problem }}"
                class="border p-4 rounded-xl">

            <input
                type="number"
                name="cost"
                value="{{ $device->cost }}"
                class="border p-4 rounded-xl">

            <select
                name="status"
                class="border p-4 rounded-xl">

                <option value="قيد الفحص"
                    {{ $device->status == 'قيد الفحص' ? 'selected' : '' }}>
                    قيد الفحص
                </option>

                <option value="جاري الإصلاح"
                    {{ $device->status == 'جاري الإصلاح' ? 'selected' : '' }}>
                    جاري الإصلاح
                </option>

                <option value="تم الإصلاح"
                    {{ $device->status == 'تم الإصلاح' ? 'selected' : '' }}>
                    تم الإصلاح
                </option>

                <option value="تم التسليم"
                    {{ $device->status == 'تم التسليم' ? 'selected' : '' }}>
                    تم التسليم
                </option>

            </select>

        </div>

        <button
            class="mt-8 bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-xl">

            حفظ التعديلات

        </button>

    </form>

</div>

</body>
</html>