<?php

declare(strict_types=1);

namespace App\Security;

use App\Entity\Voo;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\AccessDecisionManagerInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * O papel diz quem a pessoa é, o voter decide o que ela pode fazer com ESTE voo.
 *
 * @extends Voter<string, Voo>
 */
final class VooVoter extends Voter
{
    public const string ALTERAR = 'VOO_ALTERAR';

    public function __construct(private readonly AccessDecisionManagerInterface $decisao) {}

    protected function supports(string $attribute, mixed $subject): bool
    {
        return $attribute === self::ALTERAR && $subject instanceof Voo;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        return $this->decisao->decide($token, ['ROLE_ADMIN'])
            && !($subject->situacao?->encerrado() ?? false);
    }
}
