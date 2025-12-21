<?php


namespace Google\Service\CloudTalentSolution;

class CustomRankingInfo extends \Google\Model
{
  
  public const IMPORTANCE_LEVEL_IMPORTANCE_LEVEL_UNSPECIFIED = 'IMPORTANCE_LEVEL_UNSPECIFIED';
  
  public const IMPORTANCE_LEVEL_NONE = 'NONE';
  
  public const IMPORTANCE_LEVEL_LOW = 'LOW';
  
  public const IMPORTANCE_LEVEL_MILD = 'MILD';
  
  public const IMPORTANCE_LEVEL_MEDIUM = 'MEDIUM';
  
  public const IMPORTANCE_LEVEL_HIGH = 'HIGH';
  
  public const IMPORTANCE_LEVEL_EXTREME = 'EXTREME';
  
  public $importanceLevel;
  
  public $rankingExpression;

  
  public function setImportanceLevel($importanceLevel)
  {
    $this->importanceLevel = $importanceLevel;
  }
  
  public function getImportanceLevel()
  {
    return $this->importanceLevel;
  }
  
  public function setRankingExpression($rankingExpression)
  {
    $this->rankingExpression = $rankingExpression;
  }
  
  public function getRankingExpression()
  {
    return $this->rankingExpression;
  }
}


class_alias(CustomRankingInfo::class, 'Google_Service_CloudTalentSolution_CustomRankingInfo');
