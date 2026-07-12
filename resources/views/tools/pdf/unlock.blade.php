@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="Unlock PDF"
        description="Remove password protection from PDF files to access content freely."
        icon="🔓"
        category="pdf"
        tool="unlock-pdf"
        accept=".pdf"
        maxSize="50"
        :options="[
            'password' => ['type' => 'text', 'label' => 'Current Password', 'placeholder' => 'Enter PDF password']
        ]"
    />
@endsection
