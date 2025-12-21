<?php


namespace Google\Service\AdExchangeBuyerII;

class NonGuaranteedAuctionTerms extends \Google\Collection
{
  protected $collection_key = 'reservePricesPerBuyer';
  
  public $autoOptimizePrivateAuction;
  protected $reservePricesPerBuyerType = PricePerBuyer::class;
  protected $reservePricesPerBuyerDataType = 'array';

  
  public function setAutoOptimizePrivateAuction($autoOptimizePrivateAuction)
  {
    $this->autoOptimizePrivateAuction = $autoOptimizePrivateAuction;
  }
  
  public function getAutoOptimizePrivateAuction()
  {
    return $this->autoOptimizePrivateAuction;
  }
  
  public function setReservePricesPerBuyer($reservePricesPerBuyer)
  {
    $this->reservePricesPerBuyer = $reservePricesPerBuyer;
  }
  
  public function getReservePricesPerBuyer()
  {
    return $this->reservePricesPerBuyer;
  }
}


class_alias(NonGuaranteedAuctionTerms::class, 'Google_Service_AdExchangeBuyerII_NonGuaranteedAuctionTerms');
