<?php


namespace Google\Service\GamesManagement;

class ScoresResetMultipleForAllRequest extends \Google\Collection
{
  protected $collection_key = 'leaderboard_ids';
  protected $internal_gapi_mappings = [
        "leaderboardIds" => "leaderboard_ids",
  ];
  
  public $kind;
  
  public $leaderboardIds;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLeaderboardIds($leaderboardIds)
  {
    $this->leaderboardIds = $leaderboardIds;
  }
  
  public function getLeaderboardIds()
  {
    return $this->leaderboardIds;
  }
}


class_alias(ScoresResetMultipleForAllRequest::class, 'Google_Service_GamesManagement_ScoresResetMultipleForAllRequest');
