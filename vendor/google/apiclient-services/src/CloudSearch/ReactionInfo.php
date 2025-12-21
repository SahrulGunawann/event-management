<?php


namespace Google\Service\CloudSearch;

class ReactionInfo extends \Google\Model
{
  
  public $emoji;

  
  public function setEmoji($emoji)
  {
    $this->emoji = $emoji;
  }
  
  public function getEmoji()
  {
    return $this->emoji;
  }
}


class_alias(ReactionInfo::class, 'Google_Service_CloudSearch_ReactionInfo');
