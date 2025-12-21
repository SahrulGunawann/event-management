<?php


namespace Google\Service\DisplayVideo;

class CombinedAudience extends \Google\Model
{
  
  public $combinedAudienceId;
  
  public $displayName;
  
  public $name;

  
  public function setCombinedAudienceId($combinedAudienceId)
  {
    $this->combinedAudienceId = $combinedAudienceId;
  }
  
  public function getCombinedAudienceId()
  {
    return $this->combinedAudienceId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(CombinedAudience::class, 'Google_Service_DisplayVideo_CombinedAudience');
