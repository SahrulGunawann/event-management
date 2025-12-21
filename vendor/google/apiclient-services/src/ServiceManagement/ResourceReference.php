<?php


namespace Google\Service\ServiceManagement;

class ResourceReference extends \Google\Model
{
  
  public $childType;
  
  public $type;

  
  public function setChildType($childType)
  {
    $this->childType = $childType;
  }
  
  public function getChildType()
  {
    return $this->childType;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ResourceReference::class, 'Google_Service_ServiceManagement_ResourceReference');
