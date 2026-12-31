<?php

return [
    'required' => ':attribute লিখতে হবে।',
    'string' => ':attribute সঠিকভাবে লিখুন।',
    'email' => 'সঠিক ইমেইল দিন।',
    'unique' => 'এই :attribute আগেই ব্যবহার হয়েছে।',
    'confirmed' => 'দুইবার লেখা :attribute মিলছে না।',
    'regex' => ':attribute সঠিক নয়।',
    'exists' => 'বাছাই করা :attribute পাওয়া যায়নি।',
    'integer' => ':attribute সঠিক নয়।',
    'current_password' => 'পাসওয়ার্ড মিলছে না।',
    'max' => ['string' => ':attribute সর্বোচ্চ :max অক্ষরের হতে পারে।', 'numeric' => ':attribute সর্বোচ্চ :max হতে পারে।'],
    'min' => ['string' => ':attribute অন্তত :min অক্ষরের হতে হবে।', 'numeric' => ':attribute অন্তত :min হতে হবে।'],
    'password' => [
        'letters' => ':attribute-এ অন্তত একটা অক্ষর থাকতে হবে।',
        'numbers' => ':attribute-এ অন্তত একটা সংখ্যা থাকতে হবে।',
        'uncompromised' => 'এই পাসওয়ার্ড আগে ফাঁস হওয়া তালিকায় আছে। অন্য একটা দিন।',
    ],
    'attributes' => ['name' => 'নাম', 'email' => 'ইমেইল', 'password' => 'পাসওয়ার্ড', 'current_password' => 'এখনকার পাসওয়ার্ড'],
];
