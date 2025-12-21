<?php


namespace Google\Service\DisplayVideo;

class OmidAssignedTargetingOptionDetails extends \Google\Model
{
  
  public const OMID_OMID_UNSPECIFIED = 'OMID_UNSPECIFIED';
  
  public const OMID_OMID_FOR_MOBILE_DISPLAY_ADS = 'OMID_FOR_MOBILE_DISPLAY_ADS';
  
  public $omid;

  
  public function setOmid($omid)
  {
    $this->omid = $omid;
  }
  
  public function getOmid()
  {
    return $this->omid;
  }
}


class_alias(OmidAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_OmidAssignedTargetingOptionDetails');
