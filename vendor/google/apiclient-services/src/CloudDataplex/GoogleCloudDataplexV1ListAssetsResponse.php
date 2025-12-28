<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListAssetsResponse extends \Google\Collection
{
  protected $collection_key = 'assets';
  protected $assetsType = GoogleCloudDataplexV1Asset::class;
  protected $assetsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAssets($assets)
  {
    $this->assets = $assets;
  }
  
  public function getAssets()
  {
    return $this->assets;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudDataplexV1ListAssetsResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListAssetsResponse');
