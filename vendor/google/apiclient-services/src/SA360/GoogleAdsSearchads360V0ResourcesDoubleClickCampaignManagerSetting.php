<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesDoubleClickCampaignManagerSetting extends \Google\Model
{
  
  public $advertiserId;
  
  public $networkId;
  
  public $timeZone;

  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setNetworkId($networkId)
  {
    $this->networkId = $networkId;
  }
  
  public function getNetworkId()
  {
    return $this->networkId;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesDoubleClickCampaignManagerSetting::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesDoubleClickCampaignManagerSetting');
