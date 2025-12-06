@extends('layouts.app')

@section('title', 'About')

@section('content')
<div class="max-w-4xl mx-auto p-8"> <!-- smaller container -->

    <h1 class="text-5xl font-extrabold mb-14 text-gray-900 dark:text-white text-center">
        About Our Music Shop
    </h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-10"> <!-- reduced gap and columns -->

        <!-- Card 1 -->
        <div class="group bg-white dark:bg-gray-800 rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden">
            <img src="/images/pic1.jpg"
                 class="w-full h-[450px] object-cover object-center"> <!-- smaller height -->
            <div class="p-8">
                <p class="text-gray-700 dark:text-gray-300 leading-relaxed text-xl">
                    Vince Jian Nerona the wings and the backbone of the company
                </p>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="group bg-white dark:bg-gray-800 rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden">
            <img src="/images/pic2.jpg"
                 class="w-full h-[450px] object-cover object-center">
            <div class="p-8">
                <p class="text-gray-700 dark:text-gray-300 leading-relaxed text-xl">
                    Shane gamaro the frontend dev
                </p>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="group bg-white dark:bg-gray-800 rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden">
            <img src="/images/pic3.jpg"
                 class="w-full h-[450px] object-cover object-center">
            <div class="p-8">
                <p class="text-gray-700 dark:text-gray-300 leading-relaxed text-xl">
                    Jovi and Marievella the designer
                </p>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="group bg-white dark:bg-gray-800 rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden">
            <img src="/images/pic4.jpg"
                 class="w-full h-[450px] object-cover object-center">
            <div class="p-8">
                <p class="text-gray-700 dark:text-gray-300 leading-relaxed text-xl">
                    Amen!!!!!!!
                </p>
            </div>
        </div>

    </div>

    <!-- VIDEO SECTION -->
<div class="mt-16 bg-white dark:bg-gray-800 rounded-3xl shadow-xl p-6 max-w-xl mx-auto"> 
    <h2 class="text-3xl font-bold mb-6 text-gray-900 dark:text-white text-center">
        Watch Our Story
    </h2>

    <video controls class="w-full rounded-2xl shadow-md">
        <source src="/images/vid.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
</div>


</div>
@endsection
