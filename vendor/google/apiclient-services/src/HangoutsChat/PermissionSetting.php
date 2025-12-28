<?php


namespace Google\Service\HangoutsChat;

class PermissionSetting extends \Google\Model
{
  
  public $assistantManagersAllowed;
  
  public $managersAllowed;
  
  public $membersAllowed;

  
  public function setAssistantManagersAllowed($assistantManagersAllowed)
  {
    $this->assistantManagersAllowed = $assistantManagersAllowed;
  }
  
  public function getAssistantManagersAllowed()
  {
    return $this->assistantManagersAllowed;
  }
  
  public function setManagersAllowed($managersAllowed)
  {
    $this->managersAllowed = $managersAllowed;
  }
  
  public function getManagersAllowed()
  {
    return $this->managersAllowed;
  }
  
  public function setMembersAllowed($membersAllowed)
  {
    $this->membersAllowed = $membersAllowed;
  }
  
  public function getMembersAllowed()
  {
    return $this->membersAllowed;
  }
}


class_alias(PermissionSetting::class, 'Google_Service_HangoutsChat_PermissionSetting');
