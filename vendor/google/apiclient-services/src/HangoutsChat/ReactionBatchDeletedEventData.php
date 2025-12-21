<?php


namespace Google\Service\HangoutsChat;

class ReactionBatchDeletedEventData extends \Google\Collection
{
  protected $collection_key = 'reactions';
  protected $reactionsType = ReactionDeletedEventData::class;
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


class_alias(ReactionBatchDeletedEventData::class, 'Google_Service_HangoutsChat_ReactionBatchDeletedEventData');
