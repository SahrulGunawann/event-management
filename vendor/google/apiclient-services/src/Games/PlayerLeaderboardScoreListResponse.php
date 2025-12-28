<?php


namespace Google\Service\Games;

class PlayerLeaderboardScoreListResponse extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = PlayerLeaderboardScore::class;
  protected $itemsDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;
  protected $playerType = Player::class;
  protected $playerDataType = '';

  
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
  
  public function setPlayer(Player $player)
  {
    $this->player = $player;
  }
  
  public function getPlayer()
  {
    return $this->player;
  }
}


class_alias(PlayerLeaderboardScoreListResponse::class, 'Google_Service_Games_PlayerLeaderboardScoreListResponse');
