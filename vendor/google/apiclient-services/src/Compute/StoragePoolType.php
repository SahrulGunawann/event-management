<?php


namespace Google\Service\Compute;

class StoragePoolType extends \Google\Collection
{
  protected $collection_key = 'supportedDiskTypes';
  
  public $creationTimestamp;
  protected $deprecatedType = DeprecationStatus::class;
  protected $deprecatedDataType = '';
  
  public $description;
  
  public $id;
  
  public $kind;
  
  public $maxPoolProvisionedCapacityGb;
  
  public $maxPoolProvisionedIops;
  
  public $maxPoolProvisionedThroughput;
  
  public $minPoolProvisionedCapacityGb;
  
  public $minPoolProvisionedIops;
  
  public $minPoolProvisionedThroughput;
  
  public $minSizeGb;
  
  public $name;
  
  public $selfLink;
  
  public $selfLinkWithId;
  
  public $supportedDiskTypes;
  
  public $zone;

  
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
  
  public function setMaxPoolProvisionedCapacityGb($maxPoolProvisionedCapacityGb)
  {
    $this->maxPoolProvisionedCapacityGb = $maxPoolProvisionedCapacityGb;
  }
  
  public function getMaxPoolProvisionedCapacityGb()
  {
    return $this->maxPoolProvisionedCapacityGb;
  }
  
  public function setMaxPoolProvisionedIops($maxPoolProvisionedIops)
  {
    $this->maxPoolProvisionedIops = $maxPoolProvisionedIops;
  }
  
  public function getMaxPoolProvisionedIops()
  {
    return $this->maxPoolProvisionedIops;
  }
  
  public function setMaxPoolProvisionedThroughput($maxPoolProvisionedThroughput)
  {
    $this->maxPoolProvisionedThroughput = $maxPoolProvisionedThroughput;
  }
  
  public function getMaxPoolProvisionedThroughput()
  {
    return $this->maxPoolProvisionedThroughput;
  }
  
  public function setMinPoolProvisionedCapacityGb($minPoolProvisionedCapacityGb)
  {
    $this->minPoolProvisionedCapacityGb = $minPoolProvisionedCapacityGb;
  }
  
  public function getMinPoolProvisionedCapacityGb()
  {
    return $this->minPoolProvisionedCapacityGb;
  }
  
  public function setMinPoolProvisionedIops($minPoolProvisionedIops)
  {
    $this->minPoolProvisionedIops = $minPoolProvisionedIops;
  }
  
  public function getMinPoolProvisionedIops()
  {
    return $this->minPoolProvisionedIops;
  }
  
  public function setMinPoolProvisionedThroughput($minPoolProvisionedThroughput)
  {
    $this->minPoolProvisionedThroughput = $minPoolProvisionedThroughput;
  }
  
  public function getMinPoolProvisionedThroughput()
  {
    return $this->minPoolProvisionedThroughput;
  }
  
  public function setMinSizeGb($minSizeGb)
  {
    $this->minSizeGb = $minSizeGb;
  }
  
  public function getMinSizeGb()
  {
    return $this->minSizeGb;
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
  
  public function setSelfLinkWithId($selfLinkWithId)
  {
    $this->selfLinkWithId = $selfLinkWithId;
  }
  
  public function getSelfLinkWithId()
  {
    return $this->selfLinkWithId;
  }
  
  public function setSupportedDiskTypes($supportedDiskTypes)
  {
    $this->supportedDiskTypes = $supportedDiskTypes;
  }
  
  public function getSupportedDiskTypes()
  {
    return $this->supportedDiskTypes;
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


class_alias(StoragePoolType::class, 'Google_Service_Compute_StoragePoolType');
