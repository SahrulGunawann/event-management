<?php


namespace Google\Service\MigrationCenterAPI;

class AssetList extends \Google\Collection
{
  protected $collection_key = 'assetIds';
  
  public $assetIds;

  
  public function setAssetIds($assetIds)
  {
    $this->assetIds = $assetIds;
  }
  
  public function getAssetIds()
  {
    return $this->assetIds;
  }
}


class_alias(AssetList::class, 'Google_Service_MigrationCenterAPI_AssetList');
