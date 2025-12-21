<?php


namespace Google\Service\ServiceConsumerManagement;

class FieldPolicy extends \Google\Model
{
  
  public $resourcePermission;
  
  public $resourceType;
  
  public $selector;

  
  public function setResourcePermission($resourcePermission)
  {
    $this->resourcePermission = $resourcePermission;
  }
  
  public function getResourcePermission()
  {
    return $this->resourcePermission;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
  
  public function setSelector($selector)
  {
    $this->selector = $selector;
  }
  
  public function getSelector()
  {
    return $this->selector;
  }
}


class_alias(FieldPolicy::class, 'Google_Service_ServiceConsumerManagement_FieldPolicy');
