<?php

declare(strict_types=1);

namespace Acme\Checkout\Application;

enum PaymentFailure
{
    case Declined;
}

final class Payments
{
    public function verify(): ?PaymentFailure
    {
        return null;
    }

    public function accept(): string|PaymentFailure
    {
        return 'accepted';
    }

    public function isPaid(): bool
    {
        return true;
    }

    public function misread(): void
    {
        if ($this->verify()) {
            echo 'accepted';
        }
        if (!$this->verify()) {
            echo 'refused';
        }
        echo $this->verify() ? 'accepted' : 'refused';
        if ($this->isPaid() && $this->verify()) {
            echo 'accepted';
        }
        if ($this->accept()) {
            echo 'accepted';
        }
    }

    public function readProperly(): void
    {
        if (null === $this->verify()) {
            echo 'accepted';
        }
        if ($this->accept() instanceof PaymentFailure) {
            echo 'refused';
        }
        if ($this->isPaid()) {
            echo 'paid';
        }
    }
}
