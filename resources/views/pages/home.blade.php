@extends('layouts.app')

@section('title')
    <title>Home Page</title>
@endsection

@section('content')
    <h1>Student Registration Portal</h1>

    <p>
        This portal allows new students to register quickly and securely. 
        To begin the registration process, simply click the link below and fill out the required information. 
        Make sure to provide accurate details to ensure smooth enrollment.
    </p>

    <p>
        The registration form includes fields for your full name, email address, age, and other essential information. 
        Once submitted, our system will validate your inputs and guide you through the next steps.
    </p>

    <p>
        If you encounter any issues or have questions during registration, feel free to reach out to our support team.
    </p>

    <a href="{{ route('student.create') }}">Go to Student Registration Form</a>
@endsection
