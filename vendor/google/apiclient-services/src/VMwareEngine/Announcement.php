<?php


namespace Google\Service\VMwareEngine;

class Announcement extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_INACTIVE = 'INACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_CREATING = 'CREATING';
  
  public $activityType;
  
  public $cluster;
  
  public $code;
  
  public $createTime;
  
  public $description;
  
  public $metadata;
  
  public $name;
  
  public $privateCloud;
  
  public $state;
  
  public $targetResourceType;
  
  public $updateTime;

  
  public function setActivityType($activityType)
  {
    $this->activityType = $activityType;
  }
  
  public function getActivityType()
  {
    return $this->activityType;
  }
  
  public function setCluster($cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPrivateCloud($privateCloud)
  {
    $this->privateCloud = $privateCloud;
  }
  
  public function getPrivateCloud()
  {
    return $this->privateCloud;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTargetResourceType($targetResourceType)
  {
    $this->targetResourceType = $targetResourceType;
  }
  
  public function getTargetResourceType()
  {
    return $this->targetResourceType;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Announcement::class, 'Google_Service_VMwareEngine_Announcement');
