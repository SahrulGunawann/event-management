<?php


namespace Google\Service\Datalineage;

class GoogleCloudDatacatalogLineageV1Run extends \Google\Model
{
  
  public const STATE_UNKNOWN = 'UNKNOWN';
  
  public const STATE_STARTED = 'STARTED';
  
  public const STATE_COMPLETED = 'COMPLETED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_ABORTED = 'ABORTED';
  
  public $attributes;
  
  public $displayName;
  
  public $endTime;
  
  public $name;
  
  public $startTime;
  
  public $state;

  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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
}


class_alias(GoogleCloudDatacatalogLineageV1Run::class, 'Google_Service_Datalineage_GoogleCloudDatacatalogLineageV1Run');
