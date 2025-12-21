<?php


namespace Google\Service\MigrationCenterAPI;

class Source extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_INVALID = 'INVALID';
  
  public const TYPE_SOURCE_TYPE_UNKNOWN = 'SOURCE_TYPE_UNKNOWN';
  
  public const TYPE_SOURCE_TYPE_UPLOAD = 'SOURCE_TYPE_UPLOAD';
  
  public const TYPE_SOURCE_TYPE_GUEST_OS_SCAN = 'SOURCE_TYPE_GUEST_OS_SCAN';
  
  public const TYPE_SOURCE_TYPE_INVENTORY_SCAN = 'SOURCE_TYPE_INVENTORY_SCAN';
  
  public const TYPE_SOURCE_TYPE_CUSTOM = 'SOURCE_TYPE_CUSTOM';
  
  public const TYPE_SOURCE_TYPE_DISCOVERY_CLIENT = 'SOURCE_TYPE_DISCOVERY_CLIENT';
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  
  public $errorFrameCount;
  
  public $managed;
  
  public $name;
  
  public $pendingFrameCount;
  
  public $priority;
  
  public $state;
  
  public $type;
  
  public $updateTime;

  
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
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setErrorFrameCount($errorFrameCount)
  {
    $this->errorFrameCount = $errorFrameCount;
  }
  
  public function getErrorFrameCount()
  {
    return $this->errorFrameCount;
  }
  
  public function setManaged($managed)
  {
    $this->managed = $managed;
  }
  
  public function getManaged()
  {
    return $this->managed;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPendingFrameCount($pendingFrameCount)
  {
    $this->pendingFrameCount = $pendingFrameCount;
  }
  
  public function getPendingFrameCount()
  {
    return $this->pendingFrameCount;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(Source::class, 'Google_Service_MigrationCenterAPI_Source');
