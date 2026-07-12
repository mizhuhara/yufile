@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="Crop Image"
        description="Crop images to your desired size and remove unwanted parts."
        icon="✂️"
        category="image"
        tool="crop-image"
        accept=".jpg,.jpeg,.png,.webp"
        maxSize="20"
        :options="[
            'width' => ['type' => 'number', 'label' => 'Width', 'default' => 400, 'suffix' => 'px'],
            'height' => ['type' => 'number', 'label' => 'Height', 'default' => 400, 'suffix' => 'px'],
            'x' => ['type' => 'number', 'label' => 'X Offset', 'default' => 0, 'suffix' => 'px'],
            'y' => ['type' => 'number', 'label' => 'Y Offset', 'default' => 0, 'suffix' => 'px']
        ]"
    />
@endsection
