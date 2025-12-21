<?php


namespace Google\Service\AdExchangeBuyerII;

class DealServingMetadata extends \Google\Model
{
  protected $dealPauseStatusType = DealPauseStatus::class;
  protected $dealPauseStatusDataType = '';

  
  public function setDealPauseStatus(DealPauseStatus $dealPauseStatus)
  {
    $this->dealPauseStatus = $dealPauseStatus;
  }
  
  public function getDealPauseStatus()
  {
    return $this->dealPauseStatus;
  }
}


class_alias(DealServingMetadata::class, 'Google_Service_AdExchangeBuyerII_DealServingMetadata');
