<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class ListFinalizedDealsResponse extends \Google\Collection
{
  protected $collection_key = 'finalizedDeals';
  protected $finalizedDealsType = FinalizedDeal::class;
  protected $finalizedDealsDataType = 'array';
  
  public $nextPageToken;

  
  public function setFinalizedDeals($finalizedDeals)
  {
    $this->finalizedDeals = $finalizedDeals;
  }
  
  public function getFinalizedDeals()
  {
    return $this->finalizedDeals;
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


class_alias(ListFinalizedDealsResponse::class, 'Google_Service_AuthorizedBuyersMarketplace_ListFinalizedDealsResponse');
