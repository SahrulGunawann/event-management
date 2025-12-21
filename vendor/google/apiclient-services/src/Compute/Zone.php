<?php


namespace Google\Service\Compute;

class Zone extends \Google\Collection
{
  public const STATUS_DOWN = 'DOWN';
  public const STATUS_UP = 'UP';
  protected $collection_key = 'availableCpuPlatforms';
  
  public $availableCpuPlatforms;
  
  public $creationTimestamp;
  protected $deprecatedType = DeprecationStatus::class;
  protected $deprecatedDataType = '';
  
  public $description;
  
  public $id;
  
  public $kind;
  
  public $name;
  
  public $region;
  
  public $selfLink;
  
  public $status;
  
  public $supportsPzs;

  
  public function setAvailableCpuPlatforms($availableCpuPlatforms)
  {
    $this->availableCpuPlatforms = $availableCpuPlatforms;
  }
  
  public function getAvailableCpuPlatforms()
  {
    return $this->availableCpuPlatforms;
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setSupportsPzs($supportsPzs)
  {
    $this->supportsPzs = $supportsPzs;
  }
  
  public function getSupportsPzs()
  {
    return $this->supportsPzs;
  }
}


class_alias(Zone::class, 'Google_Service_Compute_Zone');
