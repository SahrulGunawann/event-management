<?php


namespace Google\Service\Dfareporting;

class Rule extends \Google\Model
{
  
  public $assetId;
  
  public $name;
  
  public $targetingTemplateId;

  
  public function setAssetId($assetId)
  {
    $this->assetId = $assetId;
  }
  
  public function getAssetId()
  {
    return $this->assetId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTargetingTemplateId($targetingTemplateId)
  {
    $this->targetingTemplateId = $targetingTemplateId;
  }
  
  public function getTargetingTemplateId()
  {
    return $this->targetingTemplateId;
  }
}


class_alias(Rule::class, 'Google_Service_Dfareporting_Rule');
