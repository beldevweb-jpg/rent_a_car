<!DOCTYPE html>
<html lang="en">
{{-- @include(' ') --}}
<body>
    <div class="row-12">
        <div class="be-wrapper">
            @include('core::layouts.head')
            {{-- <div class="bg-dark text-secondary px-4 py-5 text-center"> --}}


            @yield('content')
            @include('core::layouts.script')
        </div>
    </div>
</body>

</html>
