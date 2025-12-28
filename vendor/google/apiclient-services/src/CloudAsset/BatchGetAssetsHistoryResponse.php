<?php


namespace Google\Service\CloudAsset;

class BatchGetAssetsHistoryResponse extends \Google\Collection
{
  protected $collection_key = 'assets';
  protected $assetsType = TemporalAsset::class;
  protected $assetsDataType = 'array';

  
  public function setAssets($assets)
  {
    $this->assets = $assets;
  }
  
  public function getAssets()
  {
    return $this->assets;
  }
}


class_alias(BatchGetAssetsHistoryResponse::class, 'Google_Service_CloudAsset_BatchGetAssetsHistoryResponse');
