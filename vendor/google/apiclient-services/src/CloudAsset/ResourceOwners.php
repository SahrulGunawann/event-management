<?php


namespace Google\Service\CloudAsset;

class ResourceOwners extends \Google\Collection
{
  protected $collection_key = 'resourceOwners';
  
  public $resourceOwners;

  
  public function setResourceOwners($resourceOwners)
  {
    $this->resourceOwners = $resourceOwners;
  }
  
  public function getResourceOwners()
  {
    return $this->resourceOwners;
  }
}


class_alias(ResourceOwners::class, 'Google_Service_CloudAsset_ResourceOwners');
