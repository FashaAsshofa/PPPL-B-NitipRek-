{{--
    Ikon inline SVG. Pakai: @include('components.icon', ['name' => 'pin', 'class' => 'size-5 text-brand'])
    Warna mengikuti `currentColor` -> atur lewat class text-*.
--}}
@php $class = $class ?? 'size-6'; @endphp
@switch($name)
    @case('back')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.800" stroke-linecap="round" stroke-linejoin="round"><path d="M15 4.500 7.500 12 15 19.500"/></svg>
        @break
    @case('chevron-right')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.200" stroke-linecap="round" stroke-linejoin="round"><path d="m9 5 7 7-7 7"/></svg>
        @break
    @case('chevron-down')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.800" stroke-linecap="round" stroke-linejoin="round"><path d="m4 8.500 8 7.500 8-7.500"/></svg>
        @break
    @case('plus')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.400" stroke-linecap="round"><path d="M12 4v16M4 12h16"/></svg>
        @break
    @case('minus')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M5 12h14"/></svg>
        @break
    @case('search')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.600" stroke-linecap="round"><circle cx="10.500" cy="10.500" r="6.500"/><path d="m15.500 15.500 5 5"/></svg>
        @break
    @case('filter')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.200" stroke-linecap="round"><path d="M3 6.500h18M3 12h12.500M3 17.500h7"/></svg>
        @break
    @case('star')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2.500 2.900 6.100 6.600.8-4.900 4.600 1.300 6.600L12 17.300l-5.900 3.300 1.300-6.600L2.500 9.400l6.600-.8L12 2.500Z"/></svg>
        @break
    @case('pin')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M12 1.500a7.500 7.500 0 0 0-7.500 7.500c0 5.400 6.200 11.600 6.900 12.300a.8.800 0 0 0 1.200 0c.7-.7 6.900-6.900 6.900-12.300A7.500 7.500 0 0 0 12 1.500Zm0 10.200a2.700 2.700 0 1 1 0-5.400 2.700 2.700 0 0 1 0 5.400Z"/></svg>
        @break
    @case('clock')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9.500"/><path d="M12 6.500V12l3.500 2"/></svg>
        @break
    @case('chat')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.200" stroke-linejoin="round" stroke-linecap="round"><path d="M3.500 3.500h17v13h-11l-6 4.500v-4.500h0Z"/></svg>
        @break
    @case('bookmark')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.200" stroke-linejoin="round" stroke-linecap="round"><path d="M5.500 3h13v18L12 16.500 5.500 21Z"/></svg>
        @break
    @case('share')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.200" stroke-linecap="round"><circle cx="18" cy="5" r="2.500"/><circle cx="6" cy="12" r="2.500"/><circle cx="18" cy="19" r="2.500"/><path d="m8.300 10.800 7.400-4.600M8.300 13.200l7.400 4.600"/></svg>
        @break
    @case('home')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.800 1.800 12.300h3V21h5.700v-5.800h3V21h5.700v-8.700h3L12 2.800Z"/></svg>
        @break
    @case('messages')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.200" stroke-linecap="round" stroke-linejoin="round"><path d="M4 3h16a1.500 1.500 0 0 1 1.500 1.500v12A1.500 1.500 0 0 1 20 18H8.500L4 21.500V18a1.500 1.500 0 0 1-1.500-1.500v-12A1.500 1.500 0 0 1 4 3Z"/><path d="M7 8h10M7 12h10"/></svg>
        @break
    @case('cart')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.200" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h3l2.600 11.500h10.800L21 6.500H6.200"/><circle cx="9" cy="19.500" r="1.600"/><circle cx="17" cy="19.500" r="1.600"/></svg>
        @break
    @case('bell')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.200" stroke-linecap="round" stroke-linejoin="round"><path d="M6 17V11a6 6 0 0 1 12 0v6l2 2H4l2-2Z"/><path d="M10 21.500h4"/></svg>
        @break
    @case('user')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.200" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="7.500" r="4.500"/><path d="M3.500 21c0-4.200 3.800-6.500 8.500-6.500s8.500 2.300 8.500 6.500Z"/></svg>
        @break
    @case('phone')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="currentColor"><path d="M6.600 10.800a15.100 15.100 0 0 0 6.600 6.600l2.200-2.200a1 1 0 0 1 1-.25c1.100.37 2.300.57 3.600.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.600 21 3 13.400 3 4a1 1 0 0 1 1-1h3.500a1 1 0 0 1 1 1c0 1.250.2 2.450.57 3.570a1 1 0 0 1-.25 1.030l-2.220 2.200Z"/></svg>
        @break
    @case('video')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="currentColor"><path d="M2.500 6.500A1.500 1.500 0 0 1 4 5h11a1.500 1.500 0 0 1 1.500 1.500v3.200l5-3.700v12l-5-3.700v3.200A1.500 1.500 0 0 1 15 19H4a1.500 1.500 0 0 1-1.500-1.500v-11Z"/></svg>
        @break
    @case('image')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M5 2.500h14A2.500 2.500 0 0 1 21.500 5v14a2.500 2.500 0 0 1-2.500 2.500H5A2.500 2.500 0 0 1 2.500 19V5A2.500 2.500 0 0 1 5 2.500Zm3.400 11.200-3.400 4.500h14l-4.500-6-3 3.700-1.900-2.200-1.200 0Z" clip-rule="evenodd"/></svg>
        @break
    @case('camera')
        <svg class="{{ $class }}" viewBox="0 0 24 24"><path fill="currentColor" d="M8.800 3 7.300 5H4.500A2.500 2.500 0 0 0 2 7.500v10A2.500 2.500 0 0 0 4.500 20h15a2.500 2.500 0 0 0 2.500-2.500v-10A2.500 2.500 0 0 0 19.500 5h-2.800L15.200 3H8.800Z"/><circle cx="12" cy="12.300" r="4" fill="none" stroke="#fff" stroke-width="2.200"/></svg>
        @break
    @case('check-double')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m2 13 4 4L15 7M10 15l2 2L21 7"/></svg>
        @break
@endswitch
