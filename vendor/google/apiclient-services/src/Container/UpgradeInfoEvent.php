<?php


namespace Google\Service\Container;

class UpgradeInfoEvent extends \Google\Model
{
  
  public const EVENT_TYPE_EVENT_TYPE_UNSPECIFIED = 'EVENT_TYPE_UNSPECIFIED';
  
  public const EVENT_TYPE_END_OF_SUPPORT = 'END_OF_SUPPORT';
  
  public const EVENT_TYPE_COS_MILESTONE_VERSION_UPDATE = 'COS_MILESTONE_VERSION_UPDATE';
  
  public const EVENT_TYPE_UPGRADE_LIFECYCLE = 'UPGRADE_LIFECYCLE';
  
  public const EVENT_TYPE_DISRUPTION_EVENT = 'DISRUPTION_EVENT';
  
  public const RESOURCE_TYPE_UPGRADE_RESOURCE_TYPE_UNSPECIFIED = 'UPGRADE_RESOURCE_TYPE_UNSPECIFIED';
  
  public const RESOURCE_TYPE_MASTER = 'MASTER';
  
  public const RESOURCE_TYPE_NODE_POOL = 'NODE_POOL';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_STARTED = 'STARTED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_CANCELED = 'CANCELED';
  
  public $currentVersion;
  
  public $description;
  protected $disruptionEventType = DisruptionEvent::class;
  protected $disruptionEventDataType = '';
  
  public $endTime;
  
  public $eventType;
  
  public $extendedSupportEndTime;
  
  public $operation;
  
  public $resource;
  
  public $resourceType;
  
  public $standardSupportEndTime;
  
  public $startTime;
  
  public $state;
  
  public $targetVersion;

  
  public function setCurrentVersion($currentVersion)
  {
    $this->currentVersion = $currentVersion;
  }
  
  public function getCurrentVersion()
  {
    return $this->currentVersion;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisruptionEvent(DisruptionEvent $disruptionEvent)
  {
    $this->disruptionEvent = $disruptionEvent;
  }
  
  public function getDisruptionEvent()
  {
    return $this->disruptionEvent;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setEventType($eventType)
  {
    $this->eventType = $eventType;
  }
  
  public function getEventType()
  {
    return $this->eventType;
  }
  
  public function setExtendedSupportEndTime($extendedSupportEndTime)
  {
    $this->extendedSupportEndTime = $extendedSupportEndTime;
  }
  
  public function getExtendedSupportEndTime()
  {
    return $this->extendedSupportEndTime;
  }
  
  public function setOperation($operation)
  {
    $this->operation = $operation;
  }
  
  public function getOperation()
  {
    return $this->operation;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
  
  public function setStandardSupportEndTime($standardSupportEndTime)
  {
    $this->standardSupportEndTime = $standardSupportEndTime;
  }
  
  public function getStandardSupportEndTime()
  {
    return $this->standardSupportEndTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTargetVersion($targetVersion)
  {
    $this->targetVersion = $targetVersion;
  }
  
  public function getTargetVersion()
  {
    return $this->targetVersion;
  }
}


class_alias(UpgradeInfoEvent::class, 'Google_Service_Container_UpgradeInfoEvent');
