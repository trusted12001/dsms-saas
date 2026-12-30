<?php

namespace App\Auth;

enum Role: string
{
    case Developer = 'developer';
    case BusinessOwner = 'business-owner';
    case Manager = 'manager';
    case Sales = 'sales';
    case Accounts = 'accounts';
}
