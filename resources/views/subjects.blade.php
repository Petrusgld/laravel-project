<x-layout>
    <x-slot:judul>{{$title}}</x-slot:judul>
<div class="container mx-auto mt-8">

    <table class="table-auto w-full border border-gray-300">
            <thead>
                <tr class="bg-gray-200 text-left">
                    <th class="px-4 py-2 border">ID</th>
                    <th class="px-4 py-2 border">Name</th>
                    <th class="px-4 py-2 border">Description</th>
                </tr>
            </thead>
            <tbody class="text-white">
                @foreach ($subjects as $subject)
                <tr>
                    <td class="px-4 py-2 border">{{$loop->iteration}}</td>
                    <td class="px-4 py-2 border">{{$subject['name']}}</td>
                    <td class="px-4 py-2 border">{{$subject['description']}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
</div>
</x-layout>
