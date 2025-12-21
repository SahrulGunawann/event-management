<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedEmoji extends \Google\Model
{
  protected $customEmojiType = AppsDynamiteSharedCustomEmoji::class;
  protected $customEmojiDataType = '';
  
  public $unicode;

  
  public function setCustomEmoji(AppsDynamiteSharedCustomEmoji $customEmoji)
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


class_alias(AppsDynamiteSharedEmoji::class, 'Google_Service_CloudSearch_AppsDynamiteSharedEmoji');
