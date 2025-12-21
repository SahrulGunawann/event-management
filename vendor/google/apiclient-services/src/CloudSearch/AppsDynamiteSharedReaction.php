<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedReaction extends \Google\Model
{
  
  public $count;
  
  public $createTimestamp;
  
  public $currentUserParticipated;
  protected $emojiType = AppsDynamiteSharedEmoji::class;
  protected $emojiDataType = '';

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setCreateTimestamp($createTimestamp)
  {
    $this->createTimestamp = $createTimestamp;
  }
  
  public function getCreateTimestamp()
  {
    return $this->createTimestamp;
  }
  
  public function setCurrentUserParticipated($currentUserParticipated)
  {
    $this->currentUserParticipated = $currentUserParticipated;
  }
  
  public function getCurrentUserParticipated()
  {
    return $this->currentUserParticipated;
  }
  
  public function setEmoji(AppsDynamiteSharedEmoji $emoji)
  {
    $this->emoji = $emoji;
  }
  
  public function getEmoji()
  {
    return $this->emoji;
  }
}


class_alias(AppsDynamiteSharedReaction::class, 'Google_Service_CloudSearch_AppsDynamiteSharedReaction');
