<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>لوحة الإدارة</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-10">

    <div class="max-w-5xl mx-auto">

        <h1 class="text-4xl font-bold mb-8 text-blue-900">
            لوحة إدارة الصيانة
        </h1>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- الفورم -->

        <div class="bg-white p-8 rounded-2xl shadow-lg mb-10">

            <form method="POST" action="/admin/devices">

                @csrf

                <div class="grid grid-cols-2 gap-6">

                    <input type="text"
                        name="ticket_number"
                        placeholder="رقم الكرت"
                        class="border p-4 rounded-xl">

                    <input type="text"
                        name="customer_name"
                        placeholder="اسم العميل"
                        class="border p-4 rounded-xl">


<div class="mb-4">
    <label class="block mb-2 font-bold">
        رقم الهاتف
    </label>

    <input
        type="text"
        name="phone"
        class="w-full border p-3 rounded-xl"
        required
    >
</div>




<div class="mb-4">
    <label class="block mb-2 font-bold">
        تاريخ الاستلام
    </label>

    <input
        type="date"
        name="receive_date"
        class="w-full border p-3 rounded-xl"
        required
    >
</div>


                    <input type="text"
                        name="device_name"
                        placeholder="اسم الجهاز"
                        class="border p-4 rounded-xl">

                    <input type="text"
                        name="problem"
                        placeholder="العطل"
                        class="border p-4 rounded-xl">

                    <input type="number"
                        name="cost"
                        placeholder="التكلفة"
                        class="border p-4 rounded-xl">

               <select
    name="status"
    class="w-full border p-3 rounded-xl"
>

    <option value="قيد الفحص">قيد الفحص</option>

    <option value="جاري الإصلاح">
        جاري الإصلاح
    </option>

    <option value="تم الإصلاح">
        تم الإصلاح
    </option>

    <option value="تم التسليم">
        تم التسليم
    </option>

</select>

                </div>

                <button
                    class="mt-6 bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-xl">

                    حفظ الجهاز

                </button>

            </form>

        </div>






<form method="GET" action="/admin/devices" class="mb-6">

    <div class="flex gap-4">

        <input
            type="text"
            name="search"
            placeholder="ابحث برقم الكرت أو اسم العميل"
            class="w-full border p-4 rounded-xl"
        >

        <button
            class="bg-blue-600 text-white px-8 rounded-xl">

            بحث

        </button>

    </div>

</form>




        <!-- جدول الأجهزة -->

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

            <table class="w-full text-center">

                <thead class="bg-blue-900 text-white">

<tr>
    <th class="p-4">رقم الكرت</th>
    <th class="p-4">العميل</th>
    <th class="p-4">الجهاز</th>
    <th class="p-4">العطل</th>
    <th class="p-4">الحالة</th>
    <th class="p-4">تعديل</th>
    <th class="p-4">حذف</th>
</tr>

                </thead>

                <tbody>

                    @foreach($devices as $device)

                    <tr class="border-b">

                        <td class="p-4">
                            {{ $device->ticket_number }}
                        </td>

                        <td class="p-4">
                            {{ $device->customer_name }}
                        </td>

                        <td class="p-4">
                            {{ $device->device_name }}
                        </td>

                        <td class="p-4">
                            {{ $device->problem }}
                        </td>

                        <td class="p-4 text-blue-700 font-bold">
                            {{ $device->status }}
                        </td>



<td class="p-4">

    <a href="/admin/devices/{{ $device->id }}/edit"
       class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">

        تعديل

    </a>

</td>

<td class="p-4">

    <form action="/admin/devices/{{ $device->id }}"
          method="POST">

        @csrf
        @method('DELETE')

        <button
            onclick="return confirm('هل أنت متأكد من حذف هذا الجهاز؟')"
            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">

            حذف

        </button>

    </form>

</td>


                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</body>
</html>