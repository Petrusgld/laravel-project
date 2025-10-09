<x-layout>
    <x-slot:judul>{{$title}}</x-slot:judul>
    <div class="container mx-auto mt-8">

        <table class="table-auto w-full border border-gray-300">
            <thead>
                <tr class="bg-gray-200 text-left">
                    <th class="px-4 py-2 border">No</th>
                    <th class="px-4 py-2 border">Name</th>
                    <th class="px-4 py-2 border">Subject</th>
                    <th class="px-4 py-2 border">Phone</th>
                    <th class="px-4 py-2 border">Address</th>
                </tr>
            </thead>
            <tbody class="text-white">
                @foreach ($teachers as $teacher)
                <tr>
                    <td class="px-4 py-2 border">{{$loop->iteration}}</td>
                    <td class="px-4 py-2 border">{{$teacher->name}}</td>
                    <td class="px-4 py-2 border">{{$teacher->subject->name}}</td>
                    <td class="px-4 py-2 border">{{$teacher->phone}}</td>
                    <td class="px-4 py-2 border">{{$teacher->address}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>
