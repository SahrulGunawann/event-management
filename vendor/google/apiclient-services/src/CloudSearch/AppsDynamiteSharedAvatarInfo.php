<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedAvatarInfo extends \Google\Model
{
  protected $emojiType = AppsDynamiteSharedEmoji::class;
  protected $emojiDataType = '';

  
  public function setEmoji(AppsDynamiteSharedEmoji $emoji)
  {
    $this->emoji = $emoji;
  }
  
  public function getEmoji()
  {
    return $this->emoji;
  }
}


class_alias(AppsDynamiteSharedAvatarInfo::class, 'Google_Service_CloudSearch_AppsDynamiteSharedAvatarInfo');
