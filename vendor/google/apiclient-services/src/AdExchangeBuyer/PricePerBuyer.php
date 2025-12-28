<?php


namespace Google\Service\AdExchangeBuyer;

class PricePerBuyer extends \Google\Model
{
  public $auctionTier;
  protected $billedBuyerType = Buyer::class;
  protected $billedBuyerDataType = '';
  protected $buyerType = Buyer::class;
  protected $buyerDataType = '';
  protected $priceType = Price::class;
  protected $priceDataType = '';

  public function setAuctionTier($auctionTier)
  {
    $this->auctionTier = $auctionTier;
  }
  public function getAuctionTier()
  {
    return $this->auctionTier;
  }
  
  public function setBilledBuyer(Buyer $billedBuyer)
  {
    $this->billedBuyer = $billedBuyer;
  }
  
  public function getBilledBuyer()
  {
    return $this->billedBuyer;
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


class_alias(PricePerBuyer::class, 'Google_Service_AdExchangeBuyer_PricePerBuyer');
