@extends('layout.users.auth')
@section('title')
    Login
@endsection
@section('main')
    <section class="column flex-auto align-center justify-center w-full g-10 p-10">
       <div class="lazy-load column m-x-auto justify-center w-half max-w-500">
         <img class="w-full max-w-300 m-x-auto" src="{{ asset('favicon/logo.png') }}" alt="">
       </div>
       <form class="w-full max-w-500 bg-light column g-10 p-10 p-y-20 br-10" method="POST" onsubmit="PostRequest(event,this,MyFunc.Completed)" action="{{ url('users/post/login/process') }}">
       <input type="hidden" value="{{ csrf_token() }}" name="_token" class="input">
        <strong class="desc">Login to your Account</strong>
        <div class="cont bg-light pos-relative border-color-silver border-1 w-full h-50 br-5">
            <input type="text" name="id" placeholder="" class="h-full inp input required placeholder-input br-5 border-none bg-transparent w-full">
       
       <div class="placeholder pos-absolute">Email Address or Username</div>
         </div>
         
          
         <div class="cont bg-light pos-relative border-color-silver border-1 w-full h-50 br-5">
            <input type="password" name="password" placeholder="" class="h-full inp input required placeholder-input br-5 border-none bg-transparent w-full">
       
       <div class="placeholder pos-absolute">Account Password</div>
         </div>
          
         <button class="btn-primary-3d w-full br-5 clip-5 m-top-20">Login</button>
         <span class="m-top-10 m-x-auto">Forgot Password? <a href="{{ url('reset') }}" class="c-primary">Reset</a></span>

         <span class="m-top-10 m-x-auto">Don't have an account? <a href="{{ url('register') }}" class="c-primary">Register</a></span>



       </form>
    </section>
@endsection
@section('js')
    <script class="js">
        HandleFocus();
        HandleBlur();
        window.MyFunc = {
            Completed : function(response){
                let data=JSON.parse(response);
                if(data.status == 'success'){
                    window.location.href=data.url;
                }
            }
        }
    </script>
@endsection