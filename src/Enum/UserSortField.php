<?php

namespace App\Enum;

enum UserSortField: string
{
    case FirstName = 'firstName';
    case LastName = 'lastName';
    case Country = 'country';
    case CreatedAt = 'createdAt';
}