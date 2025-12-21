<?php


namespace Google\Service\Reseller;

class SubscriptionTransferInfo extends \Google\Model
{
  
  public $currentLegacySkuId;
  
  public $minimumTransferableSeats;
  
  public $transferabilityExpirationTime;

  
  public function setCurrentLegacySkuId($currentLegacySkuId)
  {
    $this->currentLegacySkuId = $currentLegacySkuId;
  }
  
  public function getCurrentLegacySkuId()
  {
    return $this->currentLegacySkuId;
  }
  
  public function setMinimumTransferableSeats($minimumTransferableSeats)
  {
    $this->minimumTransferableSeats = $minimumTransferableSeats;
  }
  
  public function getMinimumTransferableSeats()
  {
    return $this->minimumTransferableSeats;
  }
  
  public function setTransferabilityExpirationTime($transferabilityExpirationTime)
  {
    $this->transferabilityExpirationTime = $transferabilityExpirationTime;
  }
  
  public function getTransferabilityExpirationTime()
  {
    return $this->transferabilityExpirationTime;
  }
}


class_alias(SubscriptionTransferInfo::class, 'Google_Service_Reseller_SubscriptionTransferInfo');
