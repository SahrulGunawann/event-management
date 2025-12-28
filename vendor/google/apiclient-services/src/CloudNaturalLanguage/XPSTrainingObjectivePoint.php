<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTrainingObjectivePoint extends \Google\Model
{
  
  public $createTime;
  
  public $value;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(XPSTrainingObjectivePoint::class, 'Google_Service_CloudNaturalLanguage_XPSTrainingObjectivePoint');
