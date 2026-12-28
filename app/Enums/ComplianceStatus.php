<?php

namespace App\Enums;

enum ComplianceStatus: string
{
    case MS = 'MS';
    case TMS = 'TMS';
    case Incomplete = 'INCOMPLETE';
}
