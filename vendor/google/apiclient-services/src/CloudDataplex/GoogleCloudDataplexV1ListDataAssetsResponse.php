<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListDataAssetsResponse extends \Google\Collection
{
  protected $collection_key = 'dataAssets';
  protected $dataAssetsType = GoogleCloudDataplexV1DataAsset::class;
  protected $dataAssetsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDataAssets($dataAssets)
  {
    $this->dataAssets = $dataAssets;
  }
  
  public function getDataAssets()
  {
    return $this->dataAssets;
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


class_alias(GoogleCloudDataplexV1ListDataAssetsResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListDataAssetsResponse');
