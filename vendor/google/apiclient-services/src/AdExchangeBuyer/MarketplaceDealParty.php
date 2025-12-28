<?php


namespace Google\Service\AdExchangeBuyer;

class MarketplaceDealParty extends \Google\Model
{
  protected $buyerType = Buyer::class;
  protected $buyerDataType = '';
  protected $sellerType = Seller::class;
  protected $sellerDataType = '';

  
  public function setBuyer(Buyer $buyer)
  {
    $this->buyer = $buyer;
  }
  
  public function getBuyer()
  {
    return $this->buyer;
  }
  
  public function setSeller(Seller $seller)
  {
    $this->seller = $seller;
  }
  
  public function getSeller()
  {
    return $this->seller;
  }
}


class_alias(MarketplaceDealParty::class, 'Google_Service_AdExchangeBuyer_MarketplaceDealParty');
