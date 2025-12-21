<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1WorkloadUpdate extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_AVAILABLE = 'AVAILABLE';
  
  public const STATE_APPLIED = 'APPLIED';
  
  public const STATE_WITHDRAWN = 'WITHDRAWN';
  
  public $createTime;
  protected $detailsType = GoogleCloudAssuredworkloadsV1UpdateDetails::class;
  protected $detailsDataType = '';
  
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
  
  public function setDetails(GoogleCloudAssuredworkloadsV1UpdateDetails $details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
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


class_alias(GoogleCloudAssuredworkloadsV1WorkloadUpdate::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1WorkloadUpdate');
