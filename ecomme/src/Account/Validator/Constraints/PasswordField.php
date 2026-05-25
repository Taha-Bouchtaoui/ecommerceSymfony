<?php

declare(strict_types=1);

namespace App\Account\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class PasswordField extends Constraint
{
    public string $message = 'le password faut etre contient aux moin 8 caractere avec des caractere specialle';
}
