@extends('layout.users.auth')
@section('title')
    Register
@endsection
@section('main')
    <section class="column flex-auto align-center justify-center w-full g-10 p-10">
       <div class="lazy-load column m-x-auto justify-center w-half max-w-500">
         <img class="w-full max-w-300 m-x-auto" src="{{ asset('favicon/logo.png') }}" alt="">
       </div>
       <form class="w-full max-w-500 bg-light column g-10 p-10 p-y-20 br-10" method="POST" onsubmit="PostRequest(event,this,MyFunc.Completed)" action="{{ url('users/post/register/process') }}">
       <input type="hidden" value="{{ csrf_token() }}" name="_token" class="input">
        <strong class="desc">Join {{ ucfirst(config('app.name')) }}</strong>
        <div class="cont bg-light pos-relative border-color-silver border-1 w-full h-50 br-5">
            <input type="email" name="email" placeholder="" class="h-full inp input required placeholder-input br-5 border-none bg-transparent w-full">
       
       <div class="placeholder pos-absolute">Enter your Email Address</div>
         </div>
          <div class="cont bg-light pos-relative border-color-silver border-1 w-full h-50 br-5">
            <input type="username" name="username" placeholder="" class="h-full inp input required placeholder-input br-5 border-none bg-transparent w-full">
       
       <div class="placeholder pos-absolute">Enter your Username</div>
         </div>
          <div class="cont bg-light pos-relative border-color-silver border-1 w-full h-50 br-5">
            <input type="name" name="name" placeholder="" class="h-full inp input required placeholder-input br-5 border-none bg-transparent w-full">
       
       <div class="placeholder pos-absolute">Enter your Full Name</div>
         </div>
            <div class="cont bg-light pos-relative border-color-silver border-1 w-full h-50 br-5">
        <select name="type" id="" class="h-full inp input required placeholder-input br-5 border-none bg-transparent w-full">
            <option value="" selected disabled>Select Account Type....</option>
            <option value="advertiser">Advertiser</option>
            <option value="earner">Earner</option>
        </select>
       <div class="placeholder pos-absolute">Account Type</div>

         </div>
         <div class="cont bg-light pos-relative border-color-silver border-1 w-full h-50 br-5">
            <input type="password" name="password" placeholder="" class="h-full inp input required placeholder-input br-5 border-none bg-transparent w-full">
       
       <div class="placeholder pos-absolute">Enter a Secure Password</div>
         </div>
           <div class="cont bg-light pos-relative border-color-silver border-1 w-full h-50 br-5">
            <input type="password" name="confirm" placeholder="" class="h-full inp input required placeholder-input br-5 border-none bg-transparent w-full">
       
       <div class="placeholder pos-absolute">Re-Type Password</div>
         </div>
         <button class="btn-primary-3d w-full br-5 clip-5 m-top-20">Register</button>
         <span class="m-x-auto text-center">
            By signing up,you agree to our <br>
            <a href="" class="c-primary no-u">Terms and Conditions</a>
         </span>
         <span class="m-top-10 m-x-auto">Already have an account? <a href="{{ url('login') }}" class="c-primary">Login</a></span>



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