<?php


namespace Google\Service\Games;

class GetMultipleApplicationPlayerIdsResponse extends \Google\Collection
{
  protected $collection_key = 'playerIds';
  protected $playerIdsType = ApplicationPlayerId::class;
  protected $playerIdsDataType = 'array';

  
  public function setPlayerIds($playerIds)
  {
    $this->playerIds = $playerIds;
  }
  
  public function getPlayerIds()
  {
    return $this->playerIds;
  }
}


class_alias(GetMultipleApplicationPlayerIdsResponse::class, 'Google_Service_Games_GetMultipleApplicationPlayerIdsResponse');
