<?php


namespace Google\Service\BackupforGKE;

class SubstitutionRule extends \Google\Collection
{
  protected $collection_key = 'targetNamespaces';
  
  public $newValue;
  
  public $originalValuePattern;
  protected $targetGroupKindsType = GroupKind::class;
  protected $targetGroupKindsDataType = 'array';
  
  public $targetJsonPath;
  
  public $targetNamespaces;

  
  public function setNewValue($newValue)
  {
    $this->newValue = $newValue;
  }
  
  public function getNewValue()
  {
    return $this->newValue;
  }
  
  public function setOriginalValuePattern($originalValuePattern)
  {
    $this->originalValuePattern = $originalValuePattern;
  }
  
  public function getOriginalValuePattern()
  {
    return $this->originalValuePattern;
  }
  
  public function setTargetGroupKinds($targetGroupKinds)
  {
    $this->targetGroupKinds = $targetGroupKinds;
  }
  
  public function getTargetGroupKinds()
  {
    return $this->targetGroupKinds;
  }
  
  public function setTargetJsonPath($targetJsonPath)
  {
    $this->targetJsonPath = $targetJsonPath;
  }
  
  public function getTargetJsonPath()
  {
    return $this->targetJsonPath;
  }
  
  public function setTargetNamespaces($targetNamespaces)
  {
    $this->targetNamespaces = $targetNamespaces;
  }
  
  public function getTargetNamespaces()
  {
    return $this->targetNamespaces;
  }
}


class_alias(SubstitutionRule::class, 'Google_Service_BackupforGKE_SubstitutionRule');
