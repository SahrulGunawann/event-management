<?php


namespace Google\Service\AdExchangeBuyer;

class DealTermsNonGuaranteedAuctionTerms extends \Google\Collection
{
  protected $collection_key = 'reservePricePerBuyers';
  public $autoOptimizePrivateAuction;
  protected $reservePricePerBuyersType = PricePerBuyer::class;
  protected $reservePricePerBuyersDataType = 'array';

  public function setAutoOptimizePrivateAuction($autoOptimizePrivateAuction)
  {
    $this->autoOptimizePrivateAuction = $autoOptimizePrivateAuction;
  }
  public function getAutoOptimizePrivateAuction()
  {
    return $this->autoOptimizePrivateAuction;
  }
  
  public function setReservePricePerBuyers($reservePricePerBuyers)
  {
    $this->reservePricePerBuyers = $reservePricePerBuyers;
  }
  
  public function getReservePricePerBuyers()
  {
    return $this->reservePricePerBuyers;
  }
}


class_alias(DealTermsNonGuaranteedAuctionTerms::class, 'Google_Service_AdExchangeBuyer_DealTermsNonGuaranteedAuctionTerms');
