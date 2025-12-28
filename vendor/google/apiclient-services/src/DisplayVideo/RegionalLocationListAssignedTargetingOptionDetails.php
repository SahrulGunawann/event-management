<?php


namespace Google\Service\DisplayVideo;

class RegionalLocationListAssignedTargetingOptionDetails extends \Google\Model
{
  
  public $negative;
  
  public $regionalLocationListId;

  
  public function setNegative($negative)
  {
    $this->negative = $negative;
  }
  
  public function getNegative()
  {
    return $this->negative;
  }
  
  public function setRegionalLocationListId($regionalLocationListId)
  {
    $this->regionalLocationListId = $regionalLocationListId;
  }
  
  public function getRegionalLocationListId()
  {
    return $this->regionalLocationListId;
  }
}


class_alias(RegionalLocationListAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_RegionalLocationListAssignedTargetingOptionDetails');
