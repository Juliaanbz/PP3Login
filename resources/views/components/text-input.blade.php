@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 dark:border-gray-700 dark:bg-[#6A577399] dark:text-gray-300 focus:border-indigo-500 dark:focus:border-[#975BB3] focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm [&:-webkit-autofill]:bg-transparent [&:-webkit-autofill]:transition-colors [&:-webkit-autofill]:duration-[50000s] [&:-webkit-autofill]:[-webkit-text-fill-color:#d1d5db] dark:[&:-webkit-autofill]:[-webkit-text-fill-color:#d1d5db]']) }}>
