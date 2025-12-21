<?php


namespace Google\Service\SecurityPosture;

class ResourceSelector extends \Google\Collection
{
  protected $collection_key = 'resourceTypes';
  
  public $resourceTypes;

  
  public function setResourceTypes($resourceTypes)
  {
    $this->resourceTypes = $resourceTypes;
  }
  
  public function getResourceTypes()
  {
    return $this->resourceTypes;
  }
}


class_alias(ResourceSelector::class, 'Google_Service_SecurityPosture_ResourceSelector');
