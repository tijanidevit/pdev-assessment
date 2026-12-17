<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case New = 'New';
    case Shortlisted = 'Shortlisted';
    case Declined = 'Declined';
}
