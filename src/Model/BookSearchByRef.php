<?php


namespace App\Model;

class BookSearchByRef
{
    private ?string $ref = null;

    public function getRef(): ?string
    {
        return $this->ref;
    }

    public function setRef(?string $ref): static
    {
        $this->ref = $ref;
        return $this;
    }
}