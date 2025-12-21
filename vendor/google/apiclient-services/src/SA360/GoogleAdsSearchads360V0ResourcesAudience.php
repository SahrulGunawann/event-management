<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesAudience extends \Google\Model
{
  
  public $description;
  
  public $id;
  
  public $name;
  
  public $resourceName;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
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
}


class_alias(GoogleAdsSearchads360V0ResourcesAudience::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesAudience');
