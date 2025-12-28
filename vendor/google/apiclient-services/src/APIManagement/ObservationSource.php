<?php


namespace Google\Service\APIManagement;

class ObservationSource extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_CREATED = 'CREATED';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_ERROR = 'ERROR';
  
  public $createTime;
  protected $gclbObservationSourceType = GclbObservationSource::class;
  protected $gclbObservationSourceDataType = '';
  
  public $name;
  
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
  
  public function setGclbObservationSource(GclbObservationSource $gclbObservationSource)
  {
    $this->gclbObservationSource = $gclbObservationSource;
  }
  
  public function getGclbObservationSource()
  {
    return $this->gclbObservationSource;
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
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(ObservationSource::class, 'Google_Service_APIManagement_ObservationSource');
