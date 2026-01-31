<?php

namespace App\Entity;

use App\Enum\PointType;
use App\Repository\GpsMapRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GpsMapRepository::class)]
#[ORM\Table(name: 'gps_map')]
class GpsMap
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'gpsMaps')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\Column(length: 255)]
    private ?string $gpsLocation = null;

    #[ORM\Column(enumType: PointType::class)]
    private ?PointType $pointType = null;

    #[ORM\Column(nullable: true)]
    private ?float $distance = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;
        return $this;
    }

    public function getGpsLocation(): ?string
    {
        return $this->gpsLocation;
    }

    public function setGpsLocation(string $gpsLocation): static
    {
        $this->gpsLocation = $gpsLocation;
        return $this;
    }

    public function getPointType(): ?PointType
    {
        return $this->pointType;
    }

    public function setPointType(PointType $pointType): static
    {
        $this->pointType = $pointType;
        return $this;
    }

    public function getDistance(): ?float
    {
        return $this->distance;
    }

    public function setDistance(?float $distance): static
    {
        $this->distance = $distance;
        return $this;
    }
}
