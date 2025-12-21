<?php


namespace Google\Service\DisplayVideo;

class FirstAndThirdPartyAudienceTargetingSetting extends \Google\Model
{
  
  public $firstAndThirdPartyAudienceId;
  
  public $recency;

  
  public function setFirstAndThirdPartyAudienceId($firstAndThirdPartyAudienceId)
  {
    $this->firstAndThirdPartyAudienceId = $firstAndThirdPartyAudienceId;
  }
  
  public function getFirstAndThirdPartyAudienceId()
  {
    return $this->firstAndThirdPartyAudienceId;
  }
  
  public function setRecency($recency)
  {
    $this->recency = $recency;
  }
  
  public function getRecency()
  {
    return $this->recency;
  }
}


class_alias(FirstAndThirdPartyAudienceTargetingSetting::class, 'Google_Service_DisplayVideo_FirstAndThirdPartyAudienceTargetingSetting');
