 <script src="{{ asset('assets/libs/jquery/jquery.min.js') }}"></script>
 <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
 <script src="{{ asset('assets/libs/metismenu/metisMenu.min.js') }}"></script>
 <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
 <script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>

 <script src="{{ asset('assets/js/app.js') }}"></script>
 <script src="{{ asset('assets/libs/toastr/build/toastr.min.js') }}"></script>


 <script>
     toastr.options = {
         closeButton: false,
         debug: false,
         newestOnTop: false,
         progressBar: true,
         positionClass: 'toast-top-right',
         preventDuplicates: false,
         onclick: null,
         showDuration: '300',
         hideDuration: '1000',
         timeOut: '5000',
         extendedTimeOut: '1000',
         showEasing: 'swing',
         hideEasing: 'linear',
         showMethod: 'fadeIn',
         hideMethod: 'fadeOut'
     };

     @if (session('sukses'))
         toastr.success({!! json_encode(session('sukses')) !!});
     @endif

     @if (session('error'))
         toastr.error({!! json_encode(session('error')) !!});
     @endif

     
 </script>
