<?php


namespace Google\Service\RealTimeBidding;

class ListBuyersResponse extends \Google\Collection
{
  protected $collection_key = 'buyers';
  protected $buyersType = Buyer::class;
  protected $buyersDataType = 'array';
  
  public $nextPageToken;

  
  public function setBuyers($buyers)
  {
    $this->buyers = $buyers;
  }
  
  public function getBuyers()
  {
    return $this->buyers;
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


class_alias(ListBuyersResponse::class, 'Google_Service_RealTimeBidding_ListBuyersResponse');
