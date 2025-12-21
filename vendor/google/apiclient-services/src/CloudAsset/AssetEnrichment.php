<?php


namespace Google\Service\CloudAsset;

class AssetEnrichment extends \Google\Model
{
  protected $resourceOwnersType = ResourceOwners::class;
  protected $resourceOwnersDataType = '';

  
  public function setResourceOwners(ResourceOwners $resourceOwners)
  {
    $this->resourceOwners = $resourceOwners;
  }
  
  public function getResourceOwners()
  {
    return $this->resourceOwners;
  }
}


class_alias(AssetEnrichment::class, 'Google_Service_CloudAsset_AssetEnrichment');
