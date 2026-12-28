<?php

namespace App\Auth;

enum Role: string
{
    case Developer = 'developer';
    case SuperAdmin = 'super-admin';
    case BusinessOwner = 'business-owner';
    case Manager = 'manager';
    case Sales = 'sales';
    case Accounts = 'accounts';
}
