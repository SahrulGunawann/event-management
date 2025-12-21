<?php


namespace Google\Service\GamesManagement;

class AchievementResetAllResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  
  public $kind;
  protected $resultsType = AchievementResetResponse::class;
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


class_alias(AchievementResetAllResponse::class, 'Google_Service_GamesManagement_AchievementResetAllResponse');
