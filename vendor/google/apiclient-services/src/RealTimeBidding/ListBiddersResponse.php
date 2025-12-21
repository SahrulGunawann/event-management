<?php


namespace Google\Service\RealTimeBidding;

class ListBiddersResponse extends \Google\Collection
{
  protected $collection_key = 'bidders';
  protected $biddersType = Bidder::class;
  protected $biddersDataType = 'array';
  
  public $nextPageToken;

  
  public function setBidders($bidders)
  {
    $this->bidders = $bidders;
  }
  
  public function getBidders()
  {
    return $this->bidders;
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


class_alias(ListBiddersResponse::class, 'Google_Service_RealTimeBidding_ListBiddersResponse');
