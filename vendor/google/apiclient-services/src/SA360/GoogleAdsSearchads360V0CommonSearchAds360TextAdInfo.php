<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonSearchAds360TextAdInfo extends \Google\Model
{
  
  public $adTrackingId;
  
  public $description1;
  
  public $description2;
  
  public $displayMobileUrl;
  
  public $displayUrl;
  
  public $headline;

  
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
  
  public function setDisplayMobileUrl($displayMobileUrl)
  {
    $this->displayMobileUrl = $displayMobileUrl;
  }
  
  public function getDisplayMobileUrl()
  {
    return $this->displayMobileUrl;
  }
  
  public function setDisplayUrl($displayUrl)
  {
    $this->displayUrl = $displayUrl;
  }
  
  public function getDisplayUrl()
  {
    return $this->displayUrl;
  }
  
  public function setHeadline($headline)
  {
    $this->headline = $headline;
  }
  
  public function getHeadline()
  {
    return $this->headline;
  }
}


class_alias(GoogleAdsSearchads360V0CommonSearchAds360TextAdInfo::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonSearchAds360TextAdInfo');
