<?php


namespace Google\Service\GamesManagement;

class PlayerScoreResetAllResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  
  public $kind;
  protected $resultsType = PlayerScoreResetResponse::class;
  protected $resultsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
}


class_alias(PlayerScoreResetAllResponse::class, 'Google_Service_GamesManagement_PlayerScoreResetAllResponse');
