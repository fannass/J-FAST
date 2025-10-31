@props(['href' => route('home'), 'title', 'active' => '', 'target' => '_self'])
<?php
$active_classes = 'border-transparent dark:border-transparent';

if ($active) {
    $active_classes = "bg-green-100 dark:bg-green-700 rounded sm:bg-transparent sm:rounded-none dark:sm:bg-transparent dark:sm:rounded-none hover:opacity-100 border-jfast-primary";
}
?>
<li>
    <a class="block border-b-2 px-3 py-2 sm:py-1 sm:my-0 font-semibold transition duration-300 ease-in-out hover:border-green-500 hover:opacity-100 dark:hover:border-green-400 dark:hover:opacity-100 {{$active_classes}} {{ $active ? '' : 'text-gray-800 dark:text-gray-200' }}" style="{{ $active ? 'border-color: #2B6D59; color: #2B6D59;' : '' }}"
        href="{{$href}}" target="{{$target}}">{{ $slot }}</a>
</li>