@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="Rotate Image"
        description="Rotate your images to the perfect orientation, by any angle."
        icon="🔃"
        category="image"
        tool="rotate-image"
        accept=".jpg,.jpeg,.png,.webp"
        maxSize="20"
        :options="[
            'degrees' => ['type' => 'select', 'label' => 'Rotation Angle', 'default' => 90, 'options' => [
                ['value' => 90, 'label' => '90°'],
                ['value' => 180, 'label' => '180°'],
                ['value' => 270, 'label' => '270°']
            ]]
        ]"
    />
@endsection
