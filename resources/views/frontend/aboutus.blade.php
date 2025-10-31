@extends('frontend.layouts.app')

@section('title')
    {{ __('About Us') }}
@endsection

@section('content')
<section class="bg-[#CFF3E1] dark:bg-gray-800 text-gray-600 body-font relative">
    <div class="absolute inset-0 bg-cover bg-center z-0" 
         style="background-image: url('{{ asset('img/Wallpaper/wallpapertugu.jpg') }}'); 
            opacity: 0.4;">
    </div>
    <div class="container mx-auto flex px-5 py-20 items-center justify-center flex-col relative z-10">
        <img class="lg:w-2/6 md:w-3/6 w-5/6 mb-10 object-cover object-center rounded" alt="hero" src="{{ asset('img/logo terbaru/newlogo(withtext&desc).png') }}">
        <!-- <div class="text-center lg:w-2/3 w-full">
        <h1 class="title-font sm:text-4xl text-3xl mb-4 font-medium text-gray-900 dark:text-white dark:text-white">About J-FAST</h1>
        <p class="mb-8 leading-relaxed text-gray-800 dark:text-gray-300">Meggings kinfolk echo park stumptown DIY, kale chips beard jianbing tousled. Chambray dreamcatcher trust fund, kitsch vice godard disrupt ramps hexagon mustache umami snackwave tilde chillwave ugh. Pour-over meditation PBR&amp;B pickled ennui celiac mlkshk freegan photo booth af fingerstache pitchfork.</p>
        </div> -->
    </div>
    </section>

    <section class="text-gray-600 body-font" style="background-color: #CFF3E1;">
    <div class="container mx-auto flex px-5 pt-20 items-center justify-center flex-col relative z-10">
        <!-- <img class="lg:w-2/12 md:w-3/12 w-5/12 mb-10 object-cover object-center rounded" alt="hero" src="{{ asset('img/JFAST1000.png') }}"> -->
        <div class="text-center lg:w-2/3 w-full">
        <h1 class="title-font sm:text-4xl text-3xl mb-4 font-medium" style="color: #2B6D59;">About J-FAST (Jogja Fastabiqul Khairat)</h1>
        <!-- <p class="mb-8 leading-relaxed text-gray-800 dark:text-gray-300">Meggings kinfolk echo park stumptown DIY, kale chips beard jianbing tousled. Chambray dreamcatcher trust fund, kitsch vice godard disrupt ramps hexagon mustache umami snackwave tilde chillwave ugh. Pour-over meditation PBR&amp;B pickled ennui celiac mlkshk freegan photo booth af fingerstache pitchfork.</p> -->
        </div>
    </div>
    <div class="container py-4 mx-auto">
        <div class="px-24 w-full mx-auto text-center">
        <!-- <p class="leading-relaxed text-lg">J-FAST is the latest innovation in Yogyakarta's tourism landscape, combining healthcare excellence with the city's cultural charm. As a health tourism platform, J-FAST bridges the gap between tourists looking for a unique holiday experience and the quality health facilities available in Student City.
        This website is here as a comprehensive solution for those who want to use their vacation not only to relax, but also to improve their health and fitness. By leveraging Yogyakarta's reputation as a popular tourist destination and the development of its health infrastructure, J-FAST offers a holistic tourism experience.
        <br><br>Through an intuitive interface, website visitors can explore a variety of healthcare options, from routine check-ups to more complex medical procedures. J-FAST not only provides information about leading hospitals and clinics in Yogyakarta, but also helps tourists in planning their trips by offering packages that combine medical care with cultural exploration.
        J-FAST's uniqueness lies in its ability to integrate health aspects with the rich culture of Yogyakarta. Visitors can find recommendations for suitable tourist attractions to visit between their treatment schedules, ensuring that their trip not only benefits their health, but also enriches their cultural insight.
        <br><br>With J-FAST, Yogyakarta positions itself as a promising health tourism destination in Indonesia. This platform not only supports the development of the local tourism industry, but also contributes to improving health services in the area. Through collaboration between the tourism and health sectors, J-FAST creates a mutually beneficial ecosystem, encouraging economic growth and improving service standards in both sectors.
        As a pioneer in its field, J-FAST is paving the way for the development of health tourism in Indonesia, demonstrating the great potential this country has in attracting international medical tourists. By prioritizing service quality and local wisdom, J-FAST is not only an information portal, but also an ambassador for the excellence of health services and friendly culture of Yogyakarta.</p> -->
        <p class="leading-relaxed text-lg dark:text-gray-800">J-FAST (Jogja Fastabiqul Khairat) – Layanan Informasi Perawatan dan Relaksasi Berbasis Web di Yogyakarta. Mengusung semangat Fastabiqul Khairat untuk kebaikan melalui inovasi digital dan kesehatan holistik.
        <br><br>J-FAST adalah inovasi terbaru dalam lanskap pariwisata Yogyakarta, menggabungkan keunggulan layanan kesehatan dengan pesona budaya kota. Sebagai platform wisata kesehatan, J-FAST menjembatani kesenjangan antara wisatawan yang mencari pengalaman liburan unik dan fasilitas kesehatan berkualitas yang tersedia di Kota Pelajar.
        <br><br>Website ini hadir sebagai solusi komprehensif bagi Anda yang ingin menggunakan liburan tidak hanya untuk bersantai, tetapi juga untuk meningkatkan kesehatan dan kebugaran. Dengan memanfaatkan reputasi Yogyakarta sebagai destinasi wisata populer dan perkembangan infrastruktur kesehatannya, J-FAST menawarkan pengalaman wisata holistik.
        <br><br>J-FAST tidak hanya menyediakan informasi tentang rumah sakit dan klinik terkemuka di Yogyakarta, tetapi juga membantu wisatawan dalam merencanakan perjalanan mereka dengan menawarkan paket yang menggabungkan perawatan medis dengan eksplorasi wisata. Keunikan J-FAST terletak pada kemampuannya mengintegrasikan aspek kesehatan dengan budaya Yogyakarta yang kaya.
        <br><br>Dengan J-FAST, Yogyakarta memposisikan diri sebagai destinasi wisata kesehatan yang menjanjikan di Indonesia. Platform ini tidak hanya mendukung pengembangan industri pariwisata lokal, tetapi juga berkontribusi pada peningkatan layanan kesehatan di daerah tersebut. Melalui kolaborasi antara sektor pariwisata dan kesehatan, J-FAST menciptakan ekosistem yang saling menguntungkan dengan semangat Fastabiqul Khairat - berlomba dalam kebaikan.</p>
        <span class="inline-block h-1 w-10 rounded mt-8 mb-6" style="background-color: #2B6D59;"></span>
        <h2 class="text-gray-900 dark:text-gray-800 font-medium title-font tracking-wider text-sm mb-20">J-FAST Team</h2>
        </div>
    </div>
    </section>

    <section class="text-gray-600 body-font dark:bg-gray-700 dark:text-gray-400 overflow-hidden" style="background-color: #CFF3E1;">
    <div class="container px-5 py-24 mx-auto">
        <div class="flex flex-wrap -m-12">
        <div class="p-12 md:w-1/2 flex flex-col items-start">
        <span class="inline-block py-1 px-2 mb-4 rounded text-gray-800 text-xs font-medium tracking-widest" style="background-color: #2B6D59;">Our Vision</span>
        <h2 class="sm:text-3xl text-2xl title-font font-medium text-gray-900 dark:text-gray-800 mt-4 mb-4">"To be the leading platform connecting tourists with quality health services in Yogyakarta, combining the cultural beauty and friendliness of the city with modern medical care."
            <br><br>This vision includes several important aspects:</h2>
        <p class="leading-relaxed mb-8 dark:text-gray-800">1. Position as the main platform for health tourism
        <br> 2. Focus on Yogyakarta as a destination
        <br> 3. Emphasis on the quality of health services
        <br> 4. Integration between tourism and medical care
        <br> 5. Highlighting the unique culture and hospitality of Yogyakarta</p>
        </div>
        <div class="p-12 md:w-1/2 flex flex-col items-start">
        <span class="inline-block py-1 px-2 mb-4 rounded text-gray-800 text-xs font-medium tracking-widest" style="background-color: #2B6D59;">Our Mission</span>
        <h2 class="sm:text-3xl text-2xl title-font font-medium text-gray-900 dark:text-gray-800 mt-4 mb-4">"To be a trusted bridge connecting tourists with quality health services in Yogyakarta, while promoting the cultural richness and natural beauty of this area."
            <br><br>This mission includes several important aspects:</h2>
        <p class="leading-relaxed mb-8 dark:text-gray-800"> 1. Connecting tourists with health services
        <br> 2. Guarantee the quality of the services offered
        <br> 3. Promote Yogyakarta as a health tourism destination
        <br> 4. Combining health aspects with culture and style</p>
        </div>
        </div>
    </div>
    </section>


@endsection
