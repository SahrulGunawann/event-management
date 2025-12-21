<?php


namespace Google\Service\HangoutsChat;

class Reaction extends \Google\Model
{
  protected $emojiType = Emoji::class;
  protected $emojiDataType = '';
  
  public $name;
  protected $userType = User::class;
  protected $userDataType = '';

  
  public function setEmoji(Emoji $emoji)
  {
    $this->emoji = $emoji;
  }
  
  public function getEmoji()
  {
    return $this->emoji;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(Reaction::class, 'Google_Service_HangoutsChat_Reaction');
