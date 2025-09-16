<?php

test('faq page loads successfully', function () {
    $response = $this->get('/faq');
    
    $response->assertStatus(200);
    $response->assertViewIs('faq');
    $response->assertViewHas('faqs');
});

test('faq page displays faqs when available', function () {
    // Create some test FAQs
    \App\Models\Faq::create([
        'question' => 'Test Question 1',
        'answer' => 'Test Answer 1',
        'is_active' => true,
        'sort_order' => 1,
    ]);
    
    \App\Models\Faq::create([
        'question' => 'Test Question 2',
        'answer' => 'Test Answer 2',
        'is_active' => true,
        'sort_order' => 2,
    ]);
    
    $response = $this->get('/faq');
    
    $response->assertStatus(200);
    $response->assertSee('Test Question 1');
    $response->assertSee('Test Answer 1');
    $response->assertSee('Test Question 2');
    $response->assertSee('Test Answer 2');
});

test('faq page shows no faqs message when empty', function () {
    // Clear all FAQs
    \App\Models\Faq::truncate();
    
    $response = $this->get('/faq');
    
    $response->assertStatus(200);
    $response->assertSee('No FAQs Available');
});
