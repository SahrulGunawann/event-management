<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1CloudBigtableInstanceSpecCloudBigtableClusterSpec extends \Google\Model
{
  
  public $displayName;
  
  public $linkedResource;
  
  public $location;
  
  public $type;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setLinkedResource($linkedResource)
  {
    $this->linkedResource = $linkedResource;
  }
  
  public function getLinkedResource()
  {
    return $this->linkedResource;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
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


class_alias(GoogleCloudDatacatalogV1CloudBigtableInstanceSpecCloudBigtableClusterSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1CloudBigtableInstanceSpecCloudBigtableClusterSpec');
