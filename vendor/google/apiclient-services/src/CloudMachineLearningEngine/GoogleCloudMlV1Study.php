<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1Study extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_INACTIVE = 'INACTIVE';
  
  public const STATE_COMPLETED = 'COMPLETED';
  
  public $createTime;
  
  public $inactiveReason;
  
  public $name;
  
  public $state;
  protected $studyConfigType = GoogleCloudMlV1StudyConfig::class;
  protected $studyConfigDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setInactiveReason($inactiveReason)
  {
    $this->inactiveReason = $inactiveReason;
  }
  
  public function getInactiveReason()
  {
    return $this->inactiveReason;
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
  
  public function setStudyConfig(GoogleCloudMlV1StudyConfig $studyConfig)
  {
    $this->studyConfig = $studyConfig;
  }
  
  public function getStudyConfig()
  {
    return $this->studyConfig;
  }
}


class_alias(GoogleCloudMlV1Study::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1Study');
