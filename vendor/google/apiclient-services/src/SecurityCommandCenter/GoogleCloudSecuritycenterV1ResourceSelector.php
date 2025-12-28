<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV1ResourceSelector extends \Google\Collection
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


class_alias(GoogleCloudSecuritycenterV1ResourceSelector::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV1ResourceSelector');
