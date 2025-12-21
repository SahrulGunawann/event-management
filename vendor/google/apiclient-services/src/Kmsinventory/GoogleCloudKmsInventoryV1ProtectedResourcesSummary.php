<?php


namespace Google\Service\Kmsinventory;

class GoogleCloudKmsInventoryV1ProtectedResourcesSummary extends \Google\Model
{
  
  public $cloudProducts;
  
  public $locations;
  
  public $name;
  
  public $projectCount;
  
  public $resourceCount;
  
  public $resourceTypes;

  
  public function setCloudProducts($cloudProducts)
  {
    $this->cloudProducts = $cloudProducts;
  }
  
  public function getCloudProducts()
  {
    return $this->cloudProducts;
  }
  
  public function setLocations($locations)
  {
    $this->locations = $locations;
  }
  
  public function getLocations()
  {
    return $this->locations;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProjectCount($projectCount)
  {
    $this->projectCount = $projectCount;
  }
  
  public function getProjectCount()
  {
    return $this->projectCount;
  }
  
  public function setResourceCount($resourceCount)
  {
    $this->resourceCount = $resourceCount;
  }
  
  public function getResourceCount()
  {
    return $this->resourceCount;
  }
  
  public function setResourceTypes($resourceTypes)
  {
    $this->resourceTypes = $resourceTypes;
  }
  
  public function getResourceTypes()
  {
    return $this->resourceTypes;
  }
}


class_alias(GoogleCloudKmsInventoryV1ProtectedResourcesSummary::class, 'Google_Service_Kmsinventory_GoogleCloudKmsInventoryV1ProtectedResourcesSummary');
