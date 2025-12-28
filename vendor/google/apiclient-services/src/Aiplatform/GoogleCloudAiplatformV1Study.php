<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Study extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_INACTIVE = 'INACTIVE';
  
  public const STATE_COMPLETED = 'COMPLETED';
  
  public $createTime;
  
  public $displayName;
  
  public $inactiveReason;
  
  public $name;
  
  public $state;
  protected $studySpecType = GoogleCloudAiplatformV1StudySpec::class;
  protected $studySpecDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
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
  
  public function setStudySpec(GoogleCloudAiplatformV1StudySpec $studySpec)
  {
    $this->studySpec = $studySpec;
  }
  
  public function getStudySpec()
  {
    return $this->studySpec;
  }
}


class_alias(GoogleCloudAiplatformV1Study::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Study');
