<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesCampaignNetworkSettings extends \Google\Model
{
  
  public $targetContentNetwork;
  
  public $targetGoogleSearch;
  
  public $targetPartnerSearchNetwork;
  
  public $targetSearchNetwork;

  
  public function setTargetContentNetwork($targetContentNetwork)
  {
    $this->targetContentNetwork = $targetContentNetwork;
  }
  
  public function getTargetContentNetwork()
  {
    return $this->targetContentNetwork;
  }
  
  public function setTargetGoogleSearch($targetGoogleSearch)
  {
    $this->targetGoogleSearch = $targetGoogleSearch;
  }
  
  public function getTargetGoogleSearch()
  {
    return $this->targetGoogleSearch;
  }
  
  public function setTargetPartnerSearchNetwork($targetPartnerSearchNetwork)
  {
    $this->targetPartnerSearchNetwork = $targetPartnerSearchNetwork;
  }
  
  public function getTargetPartnerSearchNetwork()
  {
    return $this->targetPartnerSearchNetwork;
  }
  
  public function setTargetSearchNetwork($targetSearchNetwork)
  {
    $this->targetSearchNetwork = $targetSearchNetwork;
  }
  
  public function getTargetSearchNetwork()
  {
    return $this->targetSearchNetwork;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesCampaignNetworkSettings::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesCampaignNetworkSettings');
