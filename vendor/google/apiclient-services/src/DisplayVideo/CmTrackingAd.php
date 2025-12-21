<?php


namespace Google\Service\DisplayVideo;

class CmTrackingAd extends \Google\Model
{
  
  public $cmAdId;
  
  public $cmCreativeId;
  
  public $cmPlacementId;

  
  public function setCmAdId($cmAdId)
  {
    $this->cmAdId = $cmAdId;
  }
  
  public function getCmAdId()
  {
    return $this->cmAdId;
  }
  
  public function setCmCreativeId($cmCreativeId)
  {
    $this->cmCreativeId = $cmCreativeId;
  }
  
  public function getCmCreativeId()
  {
    return $this->cmCreativeId;
  }
  
  public function setCmPlacementId($cmPlacementId)
  {
    $this->cmPlacementId = $cmPlacementId;
  }
  
  public function getCmPlacementId()
  {
    return $this->cmPlacementId;
  }
}


class_alias(CmTrackingAd::class, 'Google_Service_DisplayVideo_CmTrackingAd');
