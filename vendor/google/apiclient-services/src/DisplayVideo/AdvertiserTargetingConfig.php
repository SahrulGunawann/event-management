<?php


namespace Google\Service\DisplayVideo;

class AdvertiserTargetingConfig extends \Google\Model
{
  
  public $exemptTvFromViewabilityTargeting;

  
  public function setExemptTvFromViewabilityTargeting($exemptTvFromViewabilityTargeting)
  {
    $this->exemptTvFromViewabilityTargeting = $exemptTvFromViewabilityTargeting;
  }
  
  public function getExemptTvFromViewabilityTargeting()
  {
    return $this->exemptTvFromViewabilityTargeting;
  }
}


class_alias(AdvertiserTargetingConfig::class, 'Google_Service_DisplayVideo_AdvertiserTargetingConfig');
