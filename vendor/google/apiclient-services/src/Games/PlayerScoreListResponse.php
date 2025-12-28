<?php


namespace Google\Service\Games;

class PlayerScoreListResponse extends \Google\Collection
{
  protected $collection_key = 'submittedScores';
  
  public $kind;
  protected $submittedScoresType = PlayerScoreResponse::class;
  protected $submittedScoresDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setSubmittedScores($submittedScores)
  {
    $this->submittedScores = $submittedScores;
  }
  
  public function getSubmittedScores()
  {
    return $this->submittedScores;
  }
}


class_alias(PlayerScoreListResponse::class, 'Google_Service_Games_PlayerScoreListResponse');
