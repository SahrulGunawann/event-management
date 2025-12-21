<?php


namespace Google\Service\AdExchangeBuyer;

class DealServingMetadata extends \Google\Model
{
  public $alcoholAdsAllowed;
  protected $dealPauseStatusType = DealServingMetadataDealPauseStatus::class;
  protected $dealPauseStatusDataType = '';

  public function setAlcoholAdsAllowed($alcoholAdsAllowed)
  {
    $this->alcoholAdsAllowed = $alcoholAdsAllowed;
  }
  public function getAlcoholAdsAllowed()
  {
    return $this->alcoholAdsAllowed;
  }
  
  public function setDealPauseStatus(DealServingMetadataDealPauseStatus $dealPauseStatus)
  {
    $this->dealPauseStatus = $dealPauseStatus;
  }
  
  public function getDealPauseStatus()
  {
    return $this->dealPauseStatus;
  }
}


class_alias(DealServingMetadata::class, 'Google_Service_AdExchangeBuyer_DealServingMetadata');
