<?php


namespace Google\Service\DisplayVideo;

class CustomListTargetingSetting extends \Google\Model
{
  
  public $customListId;

  
  public function setCustomListId($customListId)
  {
    $this->customListId = $customListId;
  }
  
  public function getCustomListId()
  {
    return $this->customListId;
  }
}


class_alias(CustomListTargetingSetting::class, 'Google_Service_DisplayVideo_CustomListTargetingSetting');
