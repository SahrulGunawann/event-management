<?php


namespace Google\Service\Cloudbilling;

class Category extends \Google\Model
{
  
  public $resourceFamily;
  
  public $resourceGroup;
  
  public $serviceDisplayName;
  
  public $usageType;

  
  public function setResourceFamily($resourceFamily)
  {
    $this->resourceFamily = $resourceFamily;
  }
  
  public function getResourceFamily()
  {
    return $this->resourceFamily;
  }
  
  public function setResourceGroup($resourceGroup)
  {
    $this->resourceGroup = $resourceGroup;
  }
  
  public function getResourceGroup()
  {
    return $this->resourceGroup;
  }
  
  public function setServiceDisplayName($serviceDisplayName)
  {
    $this->serviceDisplayName = $serviceDisplayName;
  }
  
  public function getServiceDisplayName()
  {
    return $this->serviceDisplayName;
  }
  
  public function setUsageType($usageType)
  {
    $this->usageType = $usageType;
  }
  
  public function getUsageType()
  {
    return $this->usageType;
  }
}


class_alias(Category::class, 'Google_Service_Cloudbilling_Category');
