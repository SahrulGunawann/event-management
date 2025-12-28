<?php


namespace Google\Service\DisplayVideo;

class CombinedAudienceTargetingSetting extends \Google\Model
{
  
  public $combinedAudienceId;

  
  public function setCombinedAudienceId($combinedAudienceId)
  {
    $this->combinedAudienceId = $combinedAudienceId;
  }
  
  public function getCombinedAudienceId()
  {
    return $this->combinedAudienceId;
  }
}


class_alias(CombinedAudienceTargetingSetting::class, 'Google_Service_DisplayVideo_CombinedAudienceTargetingSetting');
