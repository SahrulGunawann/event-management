<?php


namespace Google\Service\DisplayVideo;

class GoogleAudienceTargetingSetting extends \Google\Model
{
  
  public $googleAudienceId;

  
  public function setGoogleAudienceId($googleAudienceId)
  {
    $this->googleAudienceId = $googleAudienceId;
  }
  
  public function getGoogleAudienceId()
  {
    return $this->googleAudienceId;
  }
}


class_alias(GoogleAudienceTargetingSetting::class, 'Google_Service_DisplayVideo_GoogleAudienceTargetingSetting');
