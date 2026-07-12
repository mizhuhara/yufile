@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="Compress Image"
        description="Reduce the file size of your images while maintaining quality."
        icon="📉"
        category="image"
        tool="compress-image"
        accept=".jpg,.jpeg,.png,.webp"
        maxSize="20"
        :options="[
            'quality' => ['type' => 'range', 'label' => 'Compression Quality', 'default' => 60, 'min' => 10, 'max' => 100, 'suffix' => '%']
        ]"
    />
@endsection
