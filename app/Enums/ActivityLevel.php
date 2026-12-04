<?php

namespace App\Enums;

enum ActivityLevel: string
{
    case School = 'school';
    case District = 'district';
    case State = 'state';
    case National = 'national';
}
