<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesAdGroupAdEffectiveLabel extends \Google\Model
{
  
  public $adGroupAd;
  
  public $label;
  
  public $ownerCustomerId;
  
  public $resourceName;

  
  public function setAdGroupAd($adGroupAd)
  {
    $this->adGroupAd = $adGroupAd;
  }
  
  public function getAdGroupAd()
  {
    return $this->adGroupAd;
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


class_alias(GoogleAdsSearchads360V0ResourcesAdGroupAdEffectiveLabel::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesAdGroupAdEffectiveLabel');
