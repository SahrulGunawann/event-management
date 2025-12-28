<?php


namespace Google\Service\AdExchangeBuyerII;

class AuctionContext extends \Google\Collection
{
  protected $collection_key = 'auctionTypes';
  
  public $auctionTypes;

  
  public function setAuctionTypes($auctionTypes)
  {
    $this->auctionTypes = $auctionTypes;
  }
  
  public function getAuctionTypes()
  {
    return $this->auctionTypes;
  }
}


class_alias(AuctionContext::class, 'Google_Service_AdExchangeBuyerII_AuctionContext');
