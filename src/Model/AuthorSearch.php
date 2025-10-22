<?php 

namespace App\Model;

class AuthorSearch 
{
    private ?int $minBooks = null;
    private ?int $maxBooks = null;

    public function getMinBooks(): ?int 
    {
        return $this->minBooks;
    }


    public function setMinBooks(?int $minBooks): static
    {
        $this->minBooks = $minBooks;
        return $this;
    }

       public function getMaxBooks(): ?int
    {
        return $this->maxBooks;
    }

    public function setMaxBooks(?int $maxBooks): static
    {
        $this->maxBooks = $maxBooks;
        return $this;
    }


}