<?php

declare(strict_types=1);

/*
 * This file is part of the Stooa codebase.
 *
 * (c) 2020 - present Runroom SL
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Core\JWT\Model\Payload;

use App\Core\Entity\User;
use Ramsey\Uuid\UuidInterface;

final readonly class UserPayload implements PayloadInterface
{
    private string $name;
    private ?string $email;
    private ?string $twitter;
    private ?string $linkedin;

    public function __construct(
        User $user,
        private bool $moderator,
        private ?UuidInterface $id = null,
        private ?string $avatar = null,
    ) {
        $this->name = $user->getFullName();
        $this->email = $user->getEmail();
        $this->twitter = $user->getPublicTwitterProfile();
        $this->linkedin = $user->getPublicLinkedinProfile();
    }

    /** @return array<string, string|UuidInterface|null> */
    #[\Override]
    public function toArray(): array
    {
        return [
            'moderator' => $this->moderator ? 'true' : 'false',
            'name' => $this->name,
            'email' => $this->email,
            'twitter' => $this->twitter,
            'linkedin' => $this->linkedin,
            'id' => $this->id,
            'avatar' => $this->avatar ?? '',
        ];
    }
}
