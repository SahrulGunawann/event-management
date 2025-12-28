<?php


namespace Google\Service\NetworkManagement;

class ProviderTag extends \Google\Model
{
  
  public $category;
  
  public $resourceType;
  
  public $value;

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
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


class_alias(ProviderTag::class, 'Google_Service_NetworkManagement_ProviderTag');
