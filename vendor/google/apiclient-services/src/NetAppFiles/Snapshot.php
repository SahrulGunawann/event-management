<?php


namespace Google\Service\NetAppFiles;

class Snapshot extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_READY = 'READY';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const STATE_ERROR = 'ERROR';
  
  public $createTime;
  
  public $description;
  
  public $labels;
  
  public $name;
  
  public $state;
  
  public $stateDetails;
  
  public $usedBytes;

  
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
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateDetails($stateDetails)
  {
    $this->stateDetails = $stateDetails;
  }
  
  public function getStateDetails()
  {
    return $this->stateDetails;
  }
  public function setUsedBytes($usedBytes)
  {
    $this->usedBytes = $usedBytes;
  }
  public function getUsedBytes()
  {
    return $this->usedBytes;
  }
}


class_alias(Snapshot::class, 'Google_Service_NetAppFiles_Snapshot');
