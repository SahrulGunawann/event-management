<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class ListDealsResponse extends \Google\Collection
{
  protected $collection_key = 'deals';
  protected $dealsType = Deal::class;
  protected $dealsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDeals($deals)
  {
    $this->deals = $deals;
  }
  
  public function getDeals()
  {
    return $this->deals;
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


class_alias(ListDealsResponse::class, 'Google_Service_AuthorizedBuyersMarketplace_ListDealsResponse');
