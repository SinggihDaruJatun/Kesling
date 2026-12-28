<?php

namespace App\Enums;

enum ParameterStatus: string
{
    case Pass = 'PASS';
    case Fail = 'FAIL';
    case NotMeasured = 'NOT_MEASURED';
    case NotRequired = 'NOT_REQUIRED';
}
