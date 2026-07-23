<?php

namespace App\Modules\Automation\Enums;

enum WorkflowStatus: string
{
    case DRAFT = 'draft';
    case PUBLISHED = 'published';
    case ARCHIVED = 'archived';
}
