<?php


namespace Google\Service\AdExchangeBuyer;

class GetOrderDealsResponse extends \Google\Collection
{
  protected $collection_key = 'deals';
  protected $dealsType = MarketplaceDeal::class;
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


class_alias(GetOrderDealsResponse::class, 'Google_Service_AdExchangeBuyer_GetOrderDealsResponse');
