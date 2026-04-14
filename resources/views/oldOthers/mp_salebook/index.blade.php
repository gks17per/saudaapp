<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h2 class="mt-4">MP Sale Book</h2>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/MP Sale Book</li>
                </ol>
            </div>
            <div class="col-12 col-md-6">
                @if (session('success') || session('message'))
                    <div class="alert alert-{{ session('type') ?? 'success' }} m-3" role="alert" id="alert-message">
                        {{ session('message') ?? session('success') }}
                    </div>
                @elseif($errors->any())
                    <div class="alert alert-danger m-3" role="alert" id="alert-errors">
                        @foreach ($errors->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Sauda Book
                <a href="#" class="btn btn-primary btn-sm float-end">
                    Create Order
                </a>
            </div>
            <div class="card-body" style="padding-top: 5px;">
                <div class="m-3">
                    <h5 class="ms-3">Select the Division you want to Open</h5>
                    <div class="m-3 pt-3">
                        <a href="#" class="btn btn-danger ms-2 me-2 sauda-button" data-name="Bhopal Sauda Book">Bhopal Sauda Book</a>
                        <a href="#" class="btn btn-primary ms-2 me-2 sauda-button" data-name="Indore Sauda Book">Indore Sauda Book</a>
                        <a href="#" class="btn btn-success ms-2 me-2 sauda-button" data-name="Jabalpur Sauda Book">Jabalpur Sauda Book</a>
                        <a href="#" class="btn btn-secondary ms-2 me-2 sauda-button" data-name="Other Sauda Book">Other Sauda Book</a>

                    </div>
                </div>
            </div>
        </div>
        <!-- Message container -->
        <div id="message" class="text-success" style="display: none; margin-top: 10px;">
            This Feature is under development.
        </div>
    </div>


    <script>
        // Get all buttons with the class 'sauda-button'
        const buttons = document.querySelectorAll('.sauda-button');
        const message = document.getElementById('message');
        buttons.forEach(button => {
            button.addEventListener('click', function(event) {
                event.preventDefault(); // Prevent the default anchor click behavior
                // Get the button name from the data attribute
                const buttonName = this.getAttribute('data-name');
                message.textContent = `This Feature (${buttonName}) is under development.`; // Update the message text
                message.style.display = 'block'; // Show the message
            });
        });
    </script>

@endsection
