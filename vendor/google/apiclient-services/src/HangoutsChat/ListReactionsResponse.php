<?php


namespace Google\Service\HangoutsChat;

class ListReactionsResponse extends \Google\Collection
{
  protected $collection_key = 'reactions';
  
  public $nextPageToken;
  protected $reactionsType = Reaction::class;
  protected $reactionsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setReactions($reactions)
  {
    $this->reactions = $reactions;
  }
  
  public function getReactions()
  {
    return $this->reactions;
  }
}


class_alias(ListReactionsResponse::class, 'Google_Service_HangoutsChat_ListReactionsResponse');
