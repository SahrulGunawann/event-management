<?php


namespace Google\Service\DisplayVideo;

class OperatingSystemAssignedTargetingOptionDetails extends \Google\Model
{
  
  public $displayName;
  
  public $negative;
  
  public $targetingOptionId;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setNegative($negative)
  {
    $this->negative = $negative;
  }
  
  public function getNegative()
  {
    return $this->negative;
  }
  
  public function setTargetingOptionId($targetingOptionId)
  {
    $this->targetingOptionId = $targetingOptionId;
  }
  
  public function getTargetingOptionId()
  {
    return $this->targetingOptionId;
  }
}


class_alias(OperatingSystemAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_OperatingSystemAssignedTargetingOptionDetails');
