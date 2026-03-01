@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-verdigris-500 focus:ring-verdigris-500 rounded-md shadow-sm']) }}>
