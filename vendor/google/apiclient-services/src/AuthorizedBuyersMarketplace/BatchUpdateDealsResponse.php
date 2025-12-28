<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class BatchUpdateDealsResponse extends \Google\Collection
{
  protected $collection_key = 'deals';
  protected $dealsType = Deal::class;
  protected $dealsDataType = 'array';

  
  public function setDeals($deals)
  {
    $this->deals = $deals;
  }
  
  public function getDeals()
  {
    return $this->deals;
  }
}


class_alias(BatchUpdateDealsResponse::class, 'Google_Service_AuthorizedBuyersMarketplace_BatchUpdateDealsResponse');
