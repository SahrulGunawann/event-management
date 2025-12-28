<?php


namespace Google\Service\Dfareporting;

class StudioCreativeAssetsResponse extends \Google\Collection
{
  protected $collection_key = 'assets';
  protected $assetsType = StudioCreativeAsset::class;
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


class_alias(StudioCreativeAssetsResponse::class, 'Google_Service_Dfareporting_StudioCreativeAssetsResponse');
