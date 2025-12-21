<?php


namespace Google\Service\HangoutsChat;

class ReactionCreatedEventData extends \Google\Model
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


class_alias(ReactionCreatedEventData::class, 'Google_Service_HangoutsChat_ReactionCreatedEventData');
