<?php


namespace Google\Service\CloudHealthcare;

class SearchResourcesRequest extends \Google\Model
{
  
  public $resourceType;

  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
}


class_alias(SearchResourcesRequest::class, 'Google_Service_CloudHealthcare_SearchResourcesRequest');
