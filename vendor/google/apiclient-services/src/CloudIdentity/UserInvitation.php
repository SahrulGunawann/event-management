<?php


namespace Google\Service\CloudIdentity;

class UserInvitation extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_NOT_YET_SENT = 'NOT_YET_SENT';
  
  public const STATE_INVITED = 'INVITED';
  
  public const STATE_ACCEPTED = 'ACCEPTED';
  
  public const STATE_DECLINED = 'DECLINED';
  
  public $mailsSentCount;
  
  public $name;
  
  public $state;
  
  public $updateTime;

  
  public function setMailsSentCount($mailsSentCount)
  {
    $this->mailsSentCount = $mailsSentCount;
  }
  
  public function getMailsSentCount()
  {
    return $this->mailsSentCount;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(UserInvitation::class, 'Google_Service_CloudIdentity_UserInvitation');
