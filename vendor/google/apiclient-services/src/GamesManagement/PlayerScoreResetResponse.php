<?php


namespace Google\Service\GamesManagement;

class PlayerScoreResetResponse extends \Google\Collection
{
  protected $collection_key = 'resetScoreTimeSpans';
  
  public $definitionId;
  
  public $kind;
  
  public $resetScoreTimeSpans;

  
  public function setDefinitionId($definitionId)
  {
    $this->definitionId = $definitionId;
  }
  
  public function getDefinitionId()
  {
    return $this->definitionId;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setResetScoreTimeSpans($resetScoreTimeSpans)
  {
    $this->resetScoreTimeSpans = $resetScoreTimeSpans;
  }
  
  public function getResetScoreTimeSpans()
  {
    return $this->resetScoreTimeSpans;
  }
}


class_alias(PlayerScoreResetResponse::class, 'Google_Service_GamesManagement_PlayerScoreResetResponse');
