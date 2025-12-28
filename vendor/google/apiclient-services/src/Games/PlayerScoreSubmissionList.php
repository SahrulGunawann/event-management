<?php


namespace Google\Service\Games;

class PlayerScoreSubmissionList extends \Google\Collection
{
  protected $collection_key = 'scores';
  
  public $kind;
  protected $scoresType = ScoreSubmission::class;
  protected $scoresDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setScores($scores)
  {
    $this->scores = $scores;
  }
  
  public function getScores()
  {
    return $this->scores;
  }
}


class_alias(PlayerScoreSubmissionList::class, 'Google_Service_Games_PlayerScoreSubmissionList');
