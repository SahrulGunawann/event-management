<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2LabelLock extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  protected $capabilitiesType = GoogleAppsDriveLabelsV2LabelLockCapabilities::class;
  protected $capabilitiesDataType = '';
  
  public $choiceId;
  
  public $createTime;
  protected $creatorType = GoogleAppsDriveLabelsV2UserInfo::class;
  protected $creatorDataType = '';
  
  public $deleteTime;
  
  public $fieldId;
  
  public $name;
  
  public $state;

  
  public function setCapabilities(GoogleAppsDriveLabelsV2LabelLockCapabilities $capabilities)
  {
    $this->capabilities = $capabilities;
  }
  
  public function getCapabilities()
  {
    return $this->capabilities;
  }
  
  public function setChoiceId($choiceId)
  {
    $this->choiceId = $choiceId;
  }
  
  public function getChoiceId()
  {
    return $this->choiceId;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreator(GoogleAppsDriveLabelsV2UserInfo $creator)
  {
    $this->creator = $creator;
  }
  
  public function getCreator()
  {
    return $this->creator;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setFieldId($fieldId)
  {
    $this->fieldId = $fieldId;
  }
  
  public function getFieldId()
  {
    return $this->fieldId;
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
}


class_alias(GoogleAppsDriveLabelsV2LabelLock::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2LabelLock');
