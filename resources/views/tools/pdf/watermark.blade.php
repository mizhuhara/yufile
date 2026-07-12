@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="Watermark PDF"
        description="Add custom text watermarks to your PDF documents for branding or copyright."
        icon="💧"
        category="pdf"
        tool="watermark-pdf"
        accept=".pdf"
        maxSize="50"
        :options="[
            'watermark_text' => ['type' => 'text', 'label' => 'Watermark Text', 'placeholder' => 'Enter watermark text', 'default' => 'YUFILE']
        ]"
    />
@endsection
