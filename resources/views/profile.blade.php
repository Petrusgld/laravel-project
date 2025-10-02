<x-layout>
    <x-slot:judul>{{$title}}</x-slot:judul>
    <h1 style="color : white;">Profil Saya</h1>
    <p style="color : white;">Nama: {{ $nama }}</p>
    <p style="color : white;">Kelas: {{ $kelas }}</p>
    <p style="color : white;">Sekolah: {{ $sekolah }}</p>
</x-layout>