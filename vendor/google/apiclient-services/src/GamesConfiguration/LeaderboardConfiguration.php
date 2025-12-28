<?php


namespace Google\Service\GamesConfiguration;

class LeaderboardConfiguration extends \Google\Model
{
  
  public const SCORE_ORDER_SCORE_ORDER_UNSPECIFIED = 'SCORE_ORDER_UNSPECIFIED';
  
  public const SCORE_ORDER_LARGER_IS_BETTER = 'LARGER_IS_BETTER';
  
  public const SCORE_ORDER_SMALLER_IS_BETTER = 'SMALLER_IS_BETTER';
  protected $draftType = LeaderboardConfigurationDetail::class;
  protected $draftDataType = '';
  
  public $id;
  
  public $kind;
  protected $publishedType = LeaderboardConfigurationDetail::class;
  protected $publishedDataType = '';
  
  public $scoreMax;
  
  public $scoreMin;
  
  public $scoreOrder;
  
  public $token;

  
  public function setDraft(LeaderboardConfigurationDetail $draft)
  {
    $this->draft = $draft;
  }
  
  public function getDraft()
  {
    return $this->draft;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPublished(LeaderboardConfigurationDetail $published)
  {
    $this->published = $published;
  }
  
  public function getPublished()
  {
    return $this->published;
  }
  
  public function setScoreMax($scoreMax)
  {
    $this->scoreMax = $scoreMax;
  }
  
  public function getScoreMax()
  {
    return $this->scoreMax;
  }
  
  public function setScoreMin($scoreMin)
  {
    $this->scoreMin = $scoreMin;
  }
  
  public function getScoreMin()
  {
    return $this->scoreMin;
  }
  
  public function setScoreOrder($scoreOrder)
  {
    $this->scoreOrder = $scoreOrder;
  }
  
  public function getScoreOrder()
  {
    return $this->scoreOrder;
  }
  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
}


class_alias(LeaderboardConfiguration::class, 'Google_Service_GamesConfiguration_LeaderboardConfiguration');
