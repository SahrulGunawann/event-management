<?php


namespace Google\Service\Compute;

class Region extends \Google\Collection
{
  public const STATUS_DOWN = 'DOWN';
  public const STATUS_UP = 'UP';
  protected $collection_key = 'zones';
  
  public $creationTimestamp;
  protected $deprecatedType = DeprecationStatus::class;
  protected $deprecatedDataType = '';
  
  public $description;
  
  public $id;
  
  public $kind;
  
  public $name;
  protected $quotaStatusWarningType = RegionQuotaStatusWarning::class;
  protected $quotaStatusWarningDataType = '';
  protected $quotasType = Quota::class;
  protected $quotasDataType = 'array';
  
  public $selfLink;
  
  public $status;
  
  public $supportsPzs;
  
  public $zones;

  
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
  
  public function setQuotaStatusWarning(RegionQuotaStatusWarning $quotaStatusWarning)
  {
    $this->quotaStatusWarning = $quotaStatusWarning;
  }
  
  public function getQuotaStatusWarning()
  {
    return $this->quotaStatusWarning;
  }
  
  public function setQuotas($quotas)
  {
    $this->quotas = $quotas;
  }
  
  public function getQuotas()
  {
    return $this->quotas;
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
  
  public function setZones($zones)
  {
    $this->zones = $zones;
  }
  
  public function getZones()
  {
    return $this->zones;
  }
}


class_alias(Region::class, 'Google_Service_Compute_Region');
