<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Rôles métier LADYS AI (table `roles`, colonne `slug`).
 */
enum RoleSlug: string
{
    case Admin = 'admin';
    case SageFemme = 'sage_femme';
    case Utilisatrice = 'utilisatrice';
}
