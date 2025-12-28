<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class CloudAssetComposition extends \Google\Collection
{
  protected $collection_key = 'childAsset';
  protected $childAssetType = CloudAsset::class;
  protected $childAssetDataType = 'array';

  
  public function setChildAsset($childAsset)
  {
    $this->childAsset = $childAsset;
  }
  
  public function getChildAsset()
  {
    return $this->childAsset;
  }
}


class_alias(CloudAssetComposition::class, 'Google_Service_CloudMemorystoreforMemcached_CloudAssetComposition');
