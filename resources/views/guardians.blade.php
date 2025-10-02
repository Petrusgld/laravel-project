<x-layout>
    <x-slot:judul>{{$title}}</x-slot:judul>
<div class="container mx-auto mt-8">

    <table class="table-auto w-full border border-gray-300">
            <thead>
                <tr class="bg-gray-200 text-left">
                    <th class="px-4 py-2 border">ID</th>
                    <th class="px-4 py-2 border">Name</th>
                    <th class="px-4 py-2 border">Job</th>
                    <th class="px-4 py-2 border">Telephone</th>
                    <th class="px-4 py-2 border">Email</th>
                </tr>
            </thead>
            <tbody class="text-white">
                @foreach ($guardians as $guardian)
                <tr>
                    <td class="px-4 py-2 border">{{$loop->iteration}}</td>
                    <td class="px-4 py-2 border">{{$guardian['name']}}</td>
                    <td class="px-4 py-2 border">{{$guardian['job']}}</td>
                    <td class="px-4 py-2 border">{{$guardian['phone']}}</td>
                    <td class="px-4 py-2 border">{{$guardian['email']}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
</div>
</x-layout>
