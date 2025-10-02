<x-layout>
    <x-slot:judul>{{$title}}</x-slot:judul>
    <div class="container mx-auto mt-8">

        <table class="table-auto w-full border border-gray-300">
            <thead>
                <tr class="bg-gray-200 text-left">
                    <th class="px-4 py-2 border">No</th>
                    <th class="px-4 py-2 border">Name</th>
                    <th class="px-4 py-2 border">Class</th>
                    <th class="px-4 py-2 border">Email</th>
                    <th class="px-4 py-2 border">Address</th>
                </tr>
            </thead>
            <tbody class="text-white">
                @foreach ($students as $student)
                <tr>
                    <td class="px-4 py-2 border">{{$loop->iteration}}</td>
                    <td class="px-4 py-2 border">{{$student->name}}</td>
                    <td class="px-4 py-2 border">{{$student->classroom->name}}</td>
                    <td class="px-4 py-2 border">{{$student->email}}</td>
                    <td class="px-4 py-2 border">{{$student->address}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>
