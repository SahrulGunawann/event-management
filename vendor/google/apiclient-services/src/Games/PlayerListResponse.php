<?php


namespace Google\Service\Games;

class PlayerListResponse extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = Player::class;
  protected $itemsDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(PlayerListResponse::class, 'Google_Service_Games_PlayerListResponse');
