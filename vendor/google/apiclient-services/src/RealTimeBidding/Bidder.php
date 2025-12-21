<?php


namespace Google\Service\RealTimeBidding;

class Bidder extends \Google\Model
{
  
  public $bypassNonguaranteedDealsPretargeting;
  
  public $cookieMatchingNetworkId;
  
  public $cookieMatchingUrl;
  
  public $dealsBillingId;
  
  public $name;

  
  public function setBypassNonguaranteedDealsPretargeting($bypassNonguaranteedDealsPretargeting)
  {
    $this->bypassNonguaranteedDealsPretargeting = $bypassNonguaranteedDealsPretargeting;
  }
  
  public function getBypassNonguaranteedDealsPretargeting()
  {
    return $this->bypassNonguaranteedDealsPretargeting;
  }
  
  public function setCookieMatchingNetworkId($cookieMatchingNetworkId)
  {
    $this->cookieMatchingNetworkId = $cookieMatchingNetworkId;
  }
  
  public function getCookieMatchingNetworkId()
  {
    return $this->cookieMatchingNetworkId;
  }
  
  public function setCookieMatchingUrl($cookieMatchingUrl)
  {
    $this->cookieMatchingUrl = $cookieMatchingUrl;
  }
  
  public function getCookieMatchingUrl()
  {
    return $this->cookieMatchingUrl;
  }
  
  public function setDealsBillingId($dealsBillingId)
  {
    $this->dealsBillingId = $dealsBillingId;
  }
  
  public function getDealsBillingId()
  {
    return $this->dealsBillingId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Bidder::class, 'Google_Service_RealTimeBidding_Bidder');
