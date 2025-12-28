<?php


namespace Google\Service\Compute;

class NodeType extends \Google\Model
{
  
  public $cpuPlatform;
  
  public $creationTimestamp;
  protected $deprecatedType = DeprecationStatus::class;
  protected $deprecatedDataType = '';
  
  public $description;
  
  public $guestCpus;
  
  public $id;
  
  public $kind;
  
  public $localSsdGb;
  
  public $maxVms;
  
  public $memoryMb;
  
  public $name;
  
  public $selfLink;
  
  public $zone;

  
  public function setCpuPlatform($cpuPlatform)
  {
    $this->cpuPlatform = $cpuPlatform;
  }
  
  public function getCpuPlatform()
  {
    return $this->cpuPlatform;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDeprecated(DeprecationStatus $deprecated)
  {
    $this->deprecated = $deprecated;
  }
  
  public function getDeprecated()
  {
    return $this->deprecated;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setGuestCpus($guestCpus)
  {
    $this->guestCpus = $guestCpus;
  }
  
  public function getGuestCpus()
  {
    return $this->guestCpus;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLocalSsdGb($localSsdGb)
  {
    $this->localSsdGb = $localSsdGb;
  }
  
  public function getLocalSsdGb()
  {
    return $this->localSsdGb;
  }
  
  public function setMaxVms($maxVms)
  {
    $this->maxVms = $maxVms;
  }
  
  public function getMaxVms()
  {
    return $this->maxVms;
  }
  
  public function setMemoryMb($memoryMb)
  {
    $this->memoryMb = $memoryMb;
  }
  
  public function getMemoryMb()
  {
    return $this->memoryMb;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(NodeType::class, 'Google_Service_Compute_NodeType');
