<?php


namespace Google\Service\Connectors;

class ProvisionedResource extends \Google\Model
{
  
  public $resourceType;
  
  public $resourceUrl;

  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
  
  public function setResourceUrl($resourceUrl)
  {
    $this->resourceUrl = $resourceUrl;
  }
  
  public function getResourceUrl()
  {
    return $this->resourceUrl;
  }
}


class_alias(ProvisionedResource::class, 'Google_Service_Connectors_ProvisionedResource');
