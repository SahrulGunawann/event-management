<?php


namespace Google\Service\HangoutsChat;

class EmojiReactionSummary extends \Google\Model
{
  protected $emojiType = Emoji::class;
  protected $emojiDataType = '';
  
  public $reactionCount;

  
  public function setEmoji(Emoji $emoji)
  {
    $this->emoji = $emoji;
  }
  
  public function getEmoji()
  {
    return $this->emoji;
  }
  
  public function setReactionCount($reactionCount)
  {
    $this->reactionCount = $reactionCount;
  }
  
  public function getReactionCount()
  {
    return $this->reactionCount;
  }
}


class_alias(EmojiReactionSummary::class, 'Google_Service_HangoutsChat_EmojiReactionSummary');
