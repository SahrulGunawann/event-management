<?php


namespace Google\Service\APIManagement;

class ObservationJob extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ENABLING = 'ENABLING';
  
  public const STATE_ENABLED = 'ENABLED';
  
  public const STATE_DISABLING = 'DISABLING';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_ERROR = 'ERROR';
  protected $collection_key = 'sources';
  
  public $createTime;
  
  public $name;
  
  public $sources;
  
  public $state;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSources($sources)
  {
    $this->sources = $sources;
  }
  
  public function getSources()
  {
    return $this->sources;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(ObservationJob::class, 'Google_Service_APIManagement_ObservationJob');
