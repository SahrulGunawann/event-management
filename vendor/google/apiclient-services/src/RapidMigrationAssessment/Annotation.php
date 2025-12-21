<?php


namespace Google\Service\RapidMigrationAssessment;

class Annotation extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_TYPE_LEGACY_EXPORT_CONSENT = 'TYPE_LEGACY_EXPORT_CONSENT';
  
  public const TYPE_TYPE_QWIKLAB = 'TYPE_QWIKLAB';
  
  public $createTime;
  
  public $labels;
  
  public $name;
  
  public $type;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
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
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(Annotation::class, 'Google_Service_RapidMigrationAssessment_Annotation');
