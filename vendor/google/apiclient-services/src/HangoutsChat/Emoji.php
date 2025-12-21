<?php


namespace Google\Service\HangoutsChat;

class Emoji extends \Google\Model
{
  protected $customEmojiType = CustomEmoji::class;
  protected $customEmojiDataType = '';
  
  public $unicode;

  
  public function setCustomEmoji(CustomEmoji $customEmoji)
  {
    $this->customEmoji = $customEmoji;
  }
  
  public function getCustomEmoji()
  {
    return $this->customEmoji;
  }
  
  public function setUnicode($unicode)
  {
    $this->unicode = $unicode;
  }
  
  public function getUnicode()
  {
    return $this->unicode;
  }
}


class_alias(Emoji::class, 'Google_Service_HangoutsChat_Emoji');
