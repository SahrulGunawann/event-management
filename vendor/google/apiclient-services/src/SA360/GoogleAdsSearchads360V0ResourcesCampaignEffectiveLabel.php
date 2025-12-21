<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesCampaignEffectiveLabel extends \Google\Model
{
  
  public $campaign;
  
  public $label;
  
  public $ownerCustomerId;
  
  public $resourceName;

  
  public function setCampaign($campaign)
  {
    $this->campaign = $campaign;
  }
  
  public function getCampaign()
  {
    return $this->campaign;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setOwnerCustomerId($ownerCustomerId)
  {
    $this->ownerCustomerId = $ownerCustomerId;
  }
  
  public function getOwnerCustomerId()
  {
    return $this->ownerCustomerId;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesCampaignEffectiveLabel::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesCampaignEffectiveLabel');
