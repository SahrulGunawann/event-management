<?php


namespace Google\Service\Datalineage;

class GoogleCloudDatacatalogLineageV1EntityReference extends \Google\Model
{
  
  public $fullyQualifiedName;

  
  public function setFullyQualifiedName($fullyQualifiedName)
  {
    $this->fullyQualifiedName = $fullyQualifiedName;
  }
  
  public function getFullyQualifiedName()
  {
    return $this->fullyQualifiedName;
  }
}


class_alias(GoogleCloudDatacatalogLineageV1EntityReference::class, 'Google_Service_Datalineage_GoogleCloudDatacatalogLineageV1EntityReference');
