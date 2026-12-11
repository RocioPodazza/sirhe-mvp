<?php

namespace App\Entity;

use App\Repository\AgenteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AgenteRepository::class)]
class Agente
{

    const AREAS = ['Área Uno' => 'Área Uno', 'Área Dos' => 'Área Dos', 'Área Tres' => 'Área Tres', 'Área Cuatro' => 'Área Cuatro', 'Área Cinco' => 'Área Cinco'];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $cuil = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $usuarioCreador = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $dni = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $nombreCompleto = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $legajo = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $area = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $observaciones = null;

    #[ORM\Column(type: Types::DATETIMETZ_IMMUTABLE)]
    private ?\DateTimeImmutable $creadoEl = null;

    /**
     * @var Collection<int, Post>
     */
    #[ORM\OneToMany(targetEntity: Post::class, mappedBy: 'Agente')]
    private Collection $post;

    public function __construct()
    {
        $this->post = new ArrayCollection();
        $this->creadoEl = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCuil(): ?string
    {
        return $this->cuil;
    }

    public function setCuil(?string $cuil): static
    {
        $this->cuil = $cuil;

        return $this;
    }

    public function getUsuarioCreador(): ?User
    {
        return $this->usuarioCreador;
    }

    public function setUsuarioCreador(?User $usuarioCreador): static
    {
        $this->usuarioCreador = $usuarioCreador;

        return $this;
    }

    public function getDni(): ?string
    {
        return $this->dni;
    }

    public function setDni(?string $dni): static
    {
        $this->dni = $dni;

        return $this;
    }

    public function getNombreCompleto(): ?string
    {
        return $this->nombreCompleto;
    }

    public function setNombreCompleto(string $nombreCompleto): static
    {
        $this->nombreCompleto = $nombreCompleto;

        return $this;
    }

    public function getLegajo(): ?string
    {
        return $this->legajo;
    }

    public function setLegajo(?string $legajo): static
    {
        $this->legajo = $legajo;

        return $this;
    }

    public function getArea(): ?string
    {
        return $this->area;
    }

    public function setArea(?string $area): static
    {
        $this->area = $area;

        return $this;
    }

    public function getObservaciones(): ?string
    {
        return $this->observaciones;
    }

    public function setObservaciones(?string $observaciones): static
    {
        $this->observaciones = $observaciones;

        return $this;
    }

    public function getCreadoEl(): ?\DateTimeImmutable
    {
        return $this->creadoEl;
    }

    public function setCreadoEl(\DateTimeImmutable $creadoEl): static
    {
        $this->creadoEl = $creadoEl;

        return $this;
    }

    /**
     * @return Collection<int, Post>
     */
    public function getPost(): Collection
    {
        return $this->post;
    }

    public function addPost(Post $post): static
    {
        if (!$this->post->contains($post)) {
            $this->post->add($post);
            $post->setAgente($this);
        }

        return $this;
    }

    public function removePost(Post $post): static
    {
        if ($this->post->removeElement($post)) {
            // set the owning side to null (unless already changed)
            if ($post->getAgente() === $this) {
                $post->setAgente(null);
            }
        }

        return $this;
    }
}
