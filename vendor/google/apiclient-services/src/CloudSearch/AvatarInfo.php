<?php


namespace Google\Service\CloudSearch;

class AvatarInfo extends \Google\Model
{
  protected $emojiType = Emoji::class;
  protected $emojiDataType = '';

  
  public function setEmoji(Emoji $emoji)
  {
    $this->emoji = $emoji;
  }
  
  public function getEmoji()
  {
    return $this->emoji;
  }
}


class_alias(AvatarInfo::class, 'Google_Service_CloudSearch_AvatarInfo');
