<?php


namespace Google\Service\HangoutsChat;

class ReactionBatchCreatedEventData extends \Google\Collection
{
  protected $collection_key = 'reactions';
  protected $reactionsType = ReactionCreatedEventData::class;
  protected $reactionsDataType = 'array';

  
  public function setReactions($reactions)
  {
    $this->reactions = $reactions;
  }
  
  public function getReactions()
  {
    return $this->reactions;
  }
}


class_alias(ReactionBatchCreatedEventData::class, 'Google_Service_HangoutsChat_ReactionBatchCreatedEventData');
