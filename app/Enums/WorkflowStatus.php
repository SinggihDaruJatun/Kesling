<?php

namespace App\Enums;

enum WorkflowStatus: string
{
    case Submitted = 'submitted';
    case Verified = 'verified';
    case Rejected = 'rejected';
}
