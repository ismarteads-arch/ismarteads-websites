<?php
/** Receives parent reviews from the website. They are saved as "pending" for admin approval. */
require dirname(__DIR__) . '/app/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex');

function out(int $code, array $data): void { http_response_code($code); echo json_encode($data); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(405, ['ok' => false, 'error' => 'Method not allowed']);
if (setting('reviews_public_form', '1') !== '1') out(403, ['ok' => false, 'error' => 'Reviews are closed.']);

if (post('website') !== '') out(200, ['ok' => true]);
$ts = (int)post('ts', '0');
if ($ts && time() - $ts < 4) out(200, ['ok' => true]);
if (too_many('review', 3, 60)) out(429, ['ok' => false, 'error' => 'You have already submitted reviews recently. Thank you!']);

$name = mb_substr(strip_tags((string)post('name')), 0, 80);
$rel = mb_substr(strip_tags((string)post('relation')), 0, 80);
$content = mb_substr(strip_tags((string)post('content')), 0, 1200);
$rating = max(1, min(5, (int)post('rating', '5')));
$phone = phone_digits((string)post('phone'));

if ($name === '' || $rel === '') out(422, ['ok' => false, 'error' => 'Please enter your name and relation to the school.']);
if (mb_strlen($content) < 15) out(422, ['ok' => false, 'error' => 'Please write a few more words about your experience.']);
if (preg_match('~https?://~i', $content)) out(422, ['ok' => false, 'error' => 'Please remove links from your review.']);

hit('review');
q('INSERT INTO testimonials (name, relation, rating, content, photo, phone, source, status, featured, sort, ip, created_at) VALUES (?,?,?,?,?,?,?,?,0,0,?,?)',
    [$name, $rel, $rating, $content, null, $phone ?: null, 'website', 'pending', client_ip(), now()]);
out(200, ['ok' => true]);
