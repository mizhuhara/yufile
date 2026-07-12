@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="Protect PDF"
        description="Add password protection to your PDF files for enhanced security."
        icon="🔒"
        category="pdf"
        tool="protect-pdf"
        accept=".pdf"
        maxSize="50"
        :options="[
            'password' => ['type' => 'text', 'label' => 'New Password', 'placeholder' => 'Enter a strong password']
        ]"
    />
@endsection
