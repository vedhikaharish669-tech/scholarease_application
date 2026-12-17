<?php
/**
 * ScholarEase settings. Change the rules here and the whole site follows.
 * These are DEMONSTRATION rules, not official government scholarship rules.
 */
date_default_timezone_set('Asia/Kolkata');
ini_set('display_errors', '0');   // never show PHP warnings to visitors
ini_set('log_errors', '1');

const MAX_FAMILY_INCOME   = 250000;  // rupees per year
const MIN_MARKS           = 60;      // percent
const ELIGIBLE_CATEGORIES = ['General', 'OBC', 'SC', 'ST', 'EWS'];

const REASON_MIN     = 30;
const REASON_MAX     = 600;
const RESULT_TIMEOUT = 1800;         // result page expires after 30 minutes

const COURSES = [
    'B.E. / B.Tech', 'B.Sc', 'B.Com', 'B.A', 'BCA', 'BBA',
    'MBBS / Allied Health', 'Diploma', 'M.Tech / M.Sc / MBA / MCA',
];
const GENDERS = ['Female', 'Male', 'Other', 'Prefer not to say'];
const DOCUMENTS = [
    'marks_card'           => 'Previous marks card',
    'income_certificate'   => 'Income certificate',
    'id_proof'             => 'Student ID proof',
    'category_certificate' => 'Category certificate',
    'bank_passbook'        => 'Bank passbook',
];

/**
 * Photographs. To use your own picture, save it in images/ with the
 * name shown (for example images/hero.jpg). It then replaces the online one.
 */
const PHOTOS = [
    'hero'       => ['1523240795612-9a054b0db644', 'Students smiling while studying together around a laptop'],
    'student'    => ['1571260899304-425eee4c7efc', 'A young woman holding her textbooks'],
    'family'     => ['1758525860435-502240649c59', 'A family member helping a young student with her studies at home'],
    'graduation' => ['1627556704290-2b1f5853ff78', 'Graduates throwing their caps in the air to celebrate'],
    'campus'     => ['1760111085279-6c4b6d831acc', 'Students walking through a university campus archway'],
];
