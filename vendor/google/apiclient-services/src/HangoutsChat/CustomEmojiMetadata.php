<?php


namespace Google\Service\HangoutsChat;

class CustomEmojiMetadata extends \Google\Model
{
  protected $customEmojiType = CustomEmoji::class;
  protected $customEmojiDataType = '';

  
  public function setCustomEmoji(CustomEmoji $customEmoji)
  {
    $this->customEmoji = $customEmoji;
  }
  
  public function getCustomEmoji()
  {
    return $this->customEmoji;
  }
}


class_alias(CustomEmojiMetadata::class, 'Google_Service_HangoutsChat_CustomEmojiMetadata');
