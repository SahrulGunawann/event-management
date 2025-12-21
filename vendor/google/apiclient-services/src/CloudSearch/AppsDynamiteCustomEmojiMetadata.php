<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteCustomEmojiMetadata extends \Google\Model
{
  protected $customEmojiType = AppsDynamiteSharedCustomEmoji::class;
  protected $customEmojiDataType = '';

  
  public function setCustomEmoji(AppsDynamiteSharedCustomEmoji $customEmoji)
  {
    $this->customEmoji = $customEmoji;
  }
  
  public function getCustomEmoji()
  {
    return $this->customEmoji;
  }
}


class_alias(AppsDynamiteCustomEmojiMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteCustomEmojiMetadata');
