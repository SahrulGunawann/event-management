<?php


namespace Google\Service\HangoutsChat;

class ReactionDeletedEventData extends \Google\Model
{
  protected $reactionType = Reaction::class;
  protected $reactionDataType = '';

  
  public function setReaction(Reaction $reaction)
  {
    $this->reaction = $reaction;
  }
  
  public function getReaction()
  {
    return $this->reaction;
  }
}


class_alias(ReactionDeletedEventData::class, 'Google_Service_HangoutsChat_ReactionDeletedEventData');
