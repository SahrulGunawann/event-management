<?php


namespace Google\Service\AdExchangeBuyer;

class EditAllOrderDealsResponse extends \Google\Collection
{
  protected $collection_key = 'deals';
  protected $dealsType = MarketplaceDeal::class;
  protected $dealsDataType = 'array';
  public $orderRevisionNumber;

  
  public function setDeals($deals)
  {
    $this->deals = $deals;
  }
  
  public function getDeals()
  {
    return $this->deals;
  }
  public function setOrderRevisionNumber($orderRevisionNumber)
  {
    $this->orderRevisionNumber = $orderRevisionNumber;
  }
  public function getOrderRevisionNumber()
  {
    return $this->orderRevisionNumber;
  }
}


class_alias(EditAllOrderDealsResponse::class, 'Google_Service_AdExchangeBuyer_EditAllOrderDealsResponse');
