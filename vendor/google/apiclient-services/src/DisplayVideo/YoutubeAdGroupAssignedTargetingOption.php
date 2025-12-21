<?php


namespace Google\Service\DisplayVideo;

class YoutubeAdGroupAssignedTargetingOption extends \Google\Model
{
  protected $assignedTargetingOptionType = AssignedTargetingOption::class;
  protected $assignedTargetingOptionDataType = '';
  
  public $youtubeAdGroupId;

  
  public function setAssignedTargetingOption(AssignedTargetingOption $assignedTargetingOption)
  {
    $this->assignedTargetingOption = $assignedTargetingOption;
  }
  
  public function getAssignedTargetingOption()
  {
    return $this->assignedTargetingOption;
  }
  
  public function setYoutubeAdGroupId($youtubeAdGroupId)
  {
    $this->youtubeAdGroupId = $youtubeAdGroupId;
  }
  
  public function getYoutubeAdGroupId()
  {
    return $this->youtubeAdGroupId;
  }
}


class_alias(YoutubeAdGroupAssignedTargetingOption::class, 'Google_Service_DisplayVideo_YoutubeAdGroupAssignedTargetingOption');
