<?php


namespace Google\Service\DisplayVideo;

class AdGroupAssignedTargetingOption extends \Google\Model
{
  
  public $adGroupId;
  protected $assignedTargetingOptionType = AssignedTargetingOption::class;
  protected $assignedTargetingOptionDataType = '';

  
  public function setAdGroupId($adGroupId)
  {
    $this->adGroupId = $adGroupId;
  }
  
  public function getAdGroupId()
  {
    return $this->adGroupId;
  }
  
  public function setAssignedTargetingOption(AssignedTargetingOption $assignedTargetingOption)
  {
    $this->assignedTargetingOption = $assignedTargetingOption;
  }
  
  public function getAssignedTargetingOption()
  {
    return $this->assignedTargetingOption;
  }
}


class_alias(AdGroupAssignedTargetingOption::class, 'Google_Service_DisplayVideo_AdGroupAssignedTargetingOption');
