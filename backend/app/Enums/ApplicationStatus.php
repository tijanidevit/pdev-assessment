<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case NEW = 'new';
    case SHORTLISTED = 'shortlisted';
    case DECLINED = 'declined';
}
