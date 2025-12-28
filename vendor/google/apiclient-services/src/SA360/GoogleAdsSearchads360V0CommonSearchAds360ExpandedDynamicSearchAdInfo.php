<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonSearchAds360ExpandedDynamicSearchAdInfo extends \Google\Model
{
  
  public $adTrackingId;
  
  public $description1;
  
  public $description2;

  
  public function setAdTrackingId($adTrackingId)
  {
    $this->adTrackingId = $adTrackingId;
  }
  
  public function getAdTrackingId()
  {
    return $this->adTrackingId;
  }
  
  public function setDescription1($description1)
  {
    $this->description1 = $description1;
  }
  
  public function getDescription1()
  {
    return $this->description1;
  }
  
  public function setDescription2($description2)
  {
    $this->description2 = $description2;
  }
  
  public function getDescription2()
  {
    return $this->description2;
  }
}


class_alias(GoogleAdsSearchads360V0CommonSearchAds360ExpandedDynamicSearchAdInfo::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonSearchAds360ExpandedDynamicSearchAdInfo');
