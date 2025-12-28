<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ListTransferableSkusResponse extends \Google\Collection
{
  protected $collection_key = 'transferableSkus';
  
  public $nextPageToken;
  protected $transferableSkusType = GoogleCloudChannelV1TransferableSku::class;
  protected $transferableSkusDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTransferableSkus($transferableSkus)
  {
    $this->transferableSkus = $transferableSkus;
  }
  
  public function getTransferableSkus()
  {
    return $this->transferableSkus;
  }
}


class_alias(GoogleCloudChannelV1ListTransferableSkusResponse::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ListTransferableSkusResponse');
