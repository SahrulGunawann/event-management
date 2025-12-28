<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ListSkusResponse extends \Google\Collection
{
  protected $collection_key = 'skus';
  
  public $nextPageToken;
  protected $skusType = GoogleCloudChannelV1Sku::class;
  protected $skusDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSkus($skus)
  {
    $this->skus = $skus;
  }
  
  public function getSkus()
  {
    return $this->skus;
  }
}


class_alias(GoogleCloudChannelV1ListSkusResponse::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ListSkusResponse');
