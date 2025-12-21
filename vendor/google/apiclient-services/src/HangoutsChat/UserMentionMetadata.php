<?php


namespace Google\Service\HangoutsChat;

class UserMentionMetadata extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_ADD = 'ADD';
  
  public const TYPE_MENTION = 'MENTION';
  
  public $type;
  protected $userType = User::class;
  protected $userDataType = '';

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUser(User $user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
}


class_alias(UserMentionMetadata::class, 'Google_Service_HangoutsChat_UserMentionMetadata');
