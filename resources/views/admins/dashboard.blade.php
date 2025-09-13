@extends('layout.admins.app')
@section('title')
    Dashboard
@endsection
@section('main')
    <section class="w-full p-10 g-10 grid pc-grid-2">
        <div class="p-10 bg-light box-shadow g-5 br-10 column">
            <div class="row align-center space-between w-full g-10">
                <div class="h-50 w-50 br-10 bg-primary c-primary-text column justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="CurrentColor" viewBox="0 0 256 256"><path d="M64.12,147.8a4,4,0,0,1-4,4.2H16a8,8,0,0,1-7.8-6.17,8.35,8.35,0,0,1,1.62-6.93A67.79,67.79,0,0,1,37,117.51a40,40,0,1,1,66.46-35.8,3.94,3.94,0,0,1-2.27,4.18A64.08,64.08,0,0,0,64,144C64,145.28,64,146.54,64.12,147.8Zm182-8.91A67.76,67.76,0,0,0,219,117.51a40,40,0,1,0-66.46-35.8,3.94,3.94,0,0,0,2.27,4.18A64.08,64.08,0,0,1,192,144c0,1.28,0,2.54-.12,3.8a4,4,0,0,0,4,4.2H240a8,8,0,0,0,7.8-6.17A8.33,8.33,0,0,0,246.17,138.89Zm-89,43.18a48,48,0,1,0-58.37,0A72.13,72.13,0,0,0,65.07,212,8,8,0,0,0,72,224H184a8,8,0,0,0,6.93-12A72.15,72.15,0,0,0,157.19,182.07Z"></path></svg>
                 
                </div>
                   <strong class="font-1">100</strong>
            </div>
            <span>Total Users</span>
        </div>
         <div class="p-10 bg-light box-shadow g-5 br-10 column">
            <div class="row align-center space-between w-full g-10">
                <div class="h-50 w-50 br-10 bg-red c-white column justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="CurrentColor" viewBox="0 0 256 256"><path d="M64.12,147.8a4,4,0,0,1-4,4.2H16a8,8,0,0,1-7.8-6.17,8.35,8.35,0,0,1,1.62-6.93A67.79,67.79,0,0,1,37,117.51a40,40,0,1,1,66.46-35.8,3.94,3.94,0,0,1-2.27,4.18A64.08,64.08,0,0,0,64,144C64,145.28,64,146.54,64.12,147.8Zm182-8.91A67.76,67.76,0,0,0,219,117.51a40,40,0,1,0-66.46-35.8,3.94,3.94,0,0,0,2.27,4.18A64.08,64.08,0,0,1,192,144c0,1.28,0,2.54-.12,3.8a4,4,0,0,0,4,4.2H240a8,8,0,0,0,7.8-6.17A8.33,8.33,0,0,0,246.17,138.89Zm-89,43.18a48,48,0,1,0-58.37,0A72.13,72.13,0,0,0,65.07,212,8,8,0,0,0,72,224H184a8,8,0,0,0,6.93-12A72.15,72.15,0,0,0,157.19,182.07Z"></path></svg>
                 
                </div>
                   <strong class="font-1">20</strong>
            </div>
            <span>Banned Users</span>
        </div>
         <div class="p-10 bg-light box-shadow g-5 br-10 column">
            <div class="row align-center space-between w-full g-10">
                <div class="h-50 w-50 br-10 bg-gold c-black column justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="CurrentColor" viewBox="0 0 256 256"><path d="M224,48H32A16,16,0,0,0,16,64V192a16,16,0,0,0,16,16H224a16,16,0,0,0,16-16V64A16,16,0,0,0,224,48ZM136,176H120a8,8,0,0,1,0-16h16a8,8,0,0,1,0,16Zm64,0H168a8,8,0,0,1,0-16h32a8,8,0,0,1,0,16ZM32,88V64H224V88Z"></path></svg>

                </div>
                   <strong class="font-1">&#8358;200,000.00</strong>
            </div>
            <span>Pending Deposits</span>
        </div>
         <div class="p-10 bg-light box-shadow g-5 br-10 column">
            <div class="row align-center space-between w-full g-10">
                <div class="h-50 w-50 br-10 bg-gold c-black column justify-center">
                   <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="CurrentColor" viewBox="0 0 256 256"><path d="M216,64H56a8,8,0,0,1,0-16H192a8,8,0,0,0,0-16H56A24,24,0,0,0,32,56V184a24,24,0,0,0,24,24H216a16,16,0,0,0,16-16V80A16,16,0,0,0,216,64Zm-36,80a12,12,0,1,1,12-12A12,12,0,0,1,180,144Z"></path></svg>

                </div>
                   <strong class="font-1">&#8358;300,000.00</strong>
            </div>
            <span>Pending Withdrawals</span>
        </div>
          <div class="p-10 bg-light box-shadow g-5 br-10 column">
            <div class="row align-center space-between w-full g-10">
                <div class="h-50 w-50 br-10 bg-average-green c-white column justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="CurrentColor" viewBox="0 0 256 256"><path d="M224,48H32A16,16,0,0,0,16,64V192a16,16,0,0,0,16,16H224a16,16,0,0,0,16-16V64A16,16,0,0,0,224,48ZM136,176H120a8,8,0,0,1,0-16h16a8,8,0,0,1,0,16Zm64,0H168a8,8,0,0,1,0-16h32a8,8,0,0,1,0,16ZM32,88V64H224V88Z"></path></svg>

                </div>
                   <strong class="font-1">&#8358;200,000.00</strong>
            </div>
            <span>Successfull Deposits</span>
        </div>
         <div class="p-10 bg-light box-shadow g-5 br-10 column">
            <div class="row align-center space-between w-full g-10">
                <div class="h-50 w-50 br-10 bg-average-green c-white column justify-center">
                   <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="CurrentColor" viewBox="0 0 256 256"><path d="M216,64H56a8,8,0,0,1,0-16H192a8,8,0,0,0,0-16H56A24,24,0,0,0,32,56V184a24,24,0,0,0,24,24H216a16,16,0,0,0,16-16V80A16,16,0,0,0,216,64Zm-36,80a12,12,0,1,1,12-12A12,12,0,0,1,180,144Z"></path></svg>

                </div>
                   <strong class="font-1">&#8358;300,000.00</strong>
            </div>
            <span>Successfull Withdrawals</span>
        </div>
         <div class="p-10 bg-light box-shadow g-5 br-10 column">
            <div class="row align-center space-between w-full g-10">
                <div class="h-50 w-50 br-10 bg-red c-white column justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="CurrentColor" viewBox="0 0 256 256"><path d="M224,48H32A16,16,0,0,0,16,64V192a16,16,0,0,0,16,16H224a16,16,0,0,0,16-16V64A16,16,0,0,0,224,48ZM136,176H120a8,8,0,0,1,0-16h16a8,8,0,0,1,0,16Zm64,0H168a8,8,0,0,1,0-16h32a8,8,0,0,1,0,16ZM32,88V64H224V88Z"></path></svg>

                </div>
                   <strong class="font-1">&#8358;200,000.00</strong>
            </div>
            <span>Rejected Deposits</span>
        </div>
         <div class="p-10 bg-light box-shadow g-5 br-10 column">
            <div class="row align-center space-between w-full g-10">
                <div class="h-50 w-50 br-10 bg-red c-white column justify-center">
                   <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="CurrentColor" viewBox="0 0 256 256"><path d="M216,64H56a8,8,0,0,1,0-16H192a8,8,0,0,0,0-16H56A24,24,0,0,0,32,56V184a24,24,0,0,0,24,24H216a16,16,0,0,0,16-16V80A16,16,0,0,0,216,64Zm-36,80a12,12,0,1,1,12-12A12,12,0,0,1,180,144Z"></path></svg>

                </div>
                   <strong class="font-1">&#8358;300,000.00</strong>
            </div>
            <span>Rejected Withdrawals</span>
        </div>
    </section>
@endsection