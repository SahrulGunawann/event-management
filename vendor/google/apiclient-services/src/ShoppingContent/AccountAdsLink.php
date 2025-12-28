<?php


namespace Google\Service\ShoppingContent;

class AccountAdsLink extends \Google\Model
{
  
  public $adsId;
  
  public $status;

  
  public function setAdsId($adsId)
  {
    $this->adsId = $adsId;
  }
  
  public function getAdsId()
  {
    return $this->adsId;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(AccountAdsLink::class, 'Google_Service_ShoppingContent_AccountAdsLink');
