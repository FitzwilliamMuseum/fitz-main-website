@include('includes.structure.name-spaces')
<head>

    @include('includes.structure.meta')

    @include('includes.css.css')

    @hasSection('map')
        @mapstyles
    @endif

    @include('includes.structure.manifest')

    @yield('jsonld')

    <x-feed-links></x-feed-links>
    @include('includes.scripts.gtagconsent')
    @include('googletagmanager::head')

</head>
    <body class="doc-body c_darkmode">
        @include('googletagmanager::body')

        @include('includes.structure.accessibility')

        @include('includes.structure.nav')

        <main id="site-content">
       
            <!-- Update this with chosen header -->
            @include('includes.structure.head')

            <div class="container mt-3 p-3">
                @yield('content')
                @yield('group-visits')
                @yield('adlib')
            </div>
            
            @include('includes.structure.email-signup')
        </main>
        @include('includes.structure.footer')
        @hasSection('lookanswers')
            @yield('lookanswers')
        @endif

        @hasSection('thinkanswers')
            @yield('thinkanswers')
        @endif

        @hasSection('doanswers')
            @yield('doanswers')
        @endif

        @include('includes.scripts.javascript')


    </body>
</html>
