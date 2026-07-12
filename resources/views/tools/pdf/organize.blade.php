@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="Organize PDF Pages"
        description="Reorder and rearrange the pages of your PDF documents easily."
        icon="📊"
        category="pdf"
        tool="organize-pdf"
        accept=".pdf"
        maxSize="50"
        :options="[
            'page_order' => ['type' => 'text', 'label' => 'New Page Order', 'placeholder' => 'e.g., 3,1,2 or 5-8,2,1', 'default' => '']
        ]"
    />
@endsection
