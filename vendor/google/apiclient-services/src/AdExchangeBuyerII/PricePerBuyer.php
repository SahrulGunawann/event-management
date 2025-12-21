<?php


namespace Google\Service\AdExchangeBuyerII;

class PricePerBuyer extends \Google\Collection
{
  protected $collection_key = 'advertiserIds';
  
  public $advertiserIds;
  protected $buyerType = Buyer::class;
  protected $buyerDataType = '';
  protected $priceType = Price::class;
  protected $priceDataType = '';

  
  public function setAdvertiserIds($advertiserIds)
  {
    $this->advertiserIds = $advertiserIds;
  }
  
  public function getAdvertiserIds()
  {
    return $this->advertiserIds;
  }
  
  public function setBuyer(Buyer $buyer)
  {
    $this->buyer = $buyer;
  }
  
  public function getBuyer()
  {
    return $this->buyer;
  }
  
  public function setPrice(Price $price)
  {
    $this->price = $price;
  }
  
  public function getPrice()
  {
    return $this->price;
  }
}


class_alias(PricePerBuyer::class, 'Google_Service_AdExchangeBuyerII_PricePerBuyer');
