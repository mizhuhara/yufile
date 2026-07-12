@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="Resize Image"
        description="Change the dimensions of your images quickly and precisely."
        icon="↔️"
        category="image"
        tool="resize-image"
        accept=".jpg,.jpeg,.png,.webp"
        maxSize="20"
        :options="[
            'width' => ['type' => 'number', 'label' => 'Width', 'default' => 800, 'suffix' => 'px'],
            'height' => ['type' => 'number', 'label' => 'Height', 'default' => 600, 'suffix' => 'px'],
            'maintain_aspect_ratio' => ['type' => 'checkbox', 'label' => 'Maintain Aspect Ratio', 'default' => true]
        ]"
    />
@endsection
