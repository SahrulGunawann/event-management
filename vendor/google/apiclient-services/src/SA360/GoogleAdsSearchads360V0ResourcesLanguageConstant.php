<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesLanguageConstant extends \Google\Model
{
  
  public $code;
  
  public $id;
  
  public $name;
  
  public $resourceName;
  
  public $targetable;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setTargetable($targetable)
  {
    $this->targetable = $targetable;
  }
  
  public function getTargetable()
  {
    return $this->targetable;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesLanguageConstant::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesLanguageConstant');
