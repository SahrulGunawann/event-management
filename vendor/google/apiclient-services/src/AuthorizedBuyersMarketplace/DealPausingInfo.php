<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class DealPausingInfo extends \Google\Model
{
  
  public const PAUSE_ROLE_BUYER_SELLER_ROLE_UNSPECIFIED = 'BUYER_SELLER_ROLE_UNSPECIFIED';
  
  public const PAUSE_ROLE_BUYER = 'BUYER';
  
  public const PAUSE_ROLE_SELLER = 'SELLER';
  
  public $pauseReason;
  
  public $pauseRole;
  
  public $pausingConsented;

  
  public function setPauseReason($pauseReason)
  {
    $this->pauseReason = $pauseReason;
  }
  
  public function getPauseReason()
  {
    return $this->pauseReason;
  }
  
  public function setPauseRole($pauseRole)
  {
    $this->pauseRole = $pauseRole;
  }
  
  public function getPauseRole()
  {
    return $this->pauseRole;
  }
  
  public function setPausingConsented($pausingConsented)
  {
    $this->pausingConsented = $pausingConsented;
  }
  
  public function getPausingConsented()
  {
    return $this->pausingConsented;
  }
}


class_alias(DealPausingInfo::class, 'Google_Service_AuthorizedBuyersMarketplace_DealPausingInfo');
