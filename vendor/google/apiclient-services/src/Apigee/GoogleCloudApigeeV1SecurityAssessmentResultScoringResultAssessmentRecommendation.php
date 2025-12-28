<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityAssessmentResultScoringResultAssessmentRecommendation extends \Google\Collection
{
  
  public const VERDICT_VERDICT_UNSPECIFIED = 'VERDICT_UNSPECIFIED';
  
  public const VERDICT_PASS = 'PASS';
  
  public const VERDICT_FAIL = 'FAIL';
  
  public const VERDICT_NOT_APPLICABLE = 'NOT_APPLICABLE';
  
  public const WEIGHT_WEIGHT_UNSPECIFIED = 'WEIGHT_UNSPECIFIED';
  
  public const WEIGHT_MINOR = 'MINOR';
  
  public const WEIGHT_MODERATE = 'MODERATE';
  
  public const WEIGHT_MAJOR = 'MAJOR';
  protected $collection_key = 'recommendations';
  
  public $displayName;
  protected $recommendationsType = GoogleCloudApigeeV1SecurityAssessmentResultScoringResultAssessmentRecommendationRecommendation::class;
  protected $recommendationsDataType = 'array';
  
  public $scoreImpact;
  
  public $verdict;
  
  public $weight;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setRecommendations($recommendations)
  {
    $this->recommendations = $recommendations;
  }
  
  public function getRecommendations()
  {
    return $this->recommendations;
  }
  
  public function setScoreImpact($scoreImpact)
  {
    $this->scoreImpact = $scoreImpact;
  }
  
  public function getScoreImpact()
  {
    return $this->scoreImpact;
  }
  
  public function setVerdict($verdict)
  {
    $this->verdict = $verdict;
  }
  
  public function getVerdict()
  {
    return $this->verdict;
  }
  
  public function setWeight($weight)
  {
    $this->weight = $weight;
  }
  
  public function getWeight()
  {
    return $this->weight;
  }
}


class_alias(GoogleCloudApigeeV1SecurityAssessmentResultScoringResultAssessmentRecommendation::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityAssessmentResultScoringResultAssessmentRecommendation');
