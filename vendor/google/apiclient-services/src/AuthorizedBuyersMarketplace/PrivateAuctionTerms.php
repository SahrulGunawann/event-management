<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class PrivateAuctionTerms extends \Google\Model
{
  protected $floorPriceType = Price::class;
  protected $floorPriceDataType = '';
  
  public $openAuctionAllowed;

  
  public function setFloorPrice(Price $floorPrice)
  {
    $this->floorPrice = $floorPrice;
  }
  
  public function getFloorPrice()
  {
    return $this->floorPrice;
  }
  
  public function setOpenAuctionAllowed($openAuctionAllowed)
  {
    $this->openAuctionAllowed = $openAuctionAllowed;
  }
  
  public function getOpenAuctionAllowed()
  {
    return $this->openAuctionAllowed;
  }
}


class_alias(PrivateAuctionTerms::class, 'Google_Service_AuthorizedBuyersMarketplace_PrivateAuctionTerms');
