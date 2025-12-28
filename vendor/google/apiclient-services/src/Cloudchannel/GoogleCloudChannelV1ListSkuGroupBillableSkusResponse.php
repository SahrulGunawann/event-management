<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ListSkuGroupBillableSkusResponse extends \Google\Collection
{
  protected $collection_key = 'billableSkus';
  protected $billableSkusType = GoogleCloudChannelV1BillableSku::class;
  protected $billableSkusDataType = 'array';
  
  public $nextPageToken;

  
  public function setBillableSkus($billableSkus)
  {
    $this->billableSkus = $billableSkus;
  }
  
  public function getBillableSkus()
  {
    return $this->billableSkus;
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


class_alias(GoogleCloudChannelV1ListSkuGroupBillableSkusResponse::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ListSkuGroupBillableSkusResponse');
