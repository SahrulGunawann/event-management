<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityAssessmentResultScoringResult extends \Google\Model
{
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_LOW = 'LOW';
  
  public const SEVERITY_MEDIUM = 'MEDIUM';
  
  public const SEVERITY_HIGH = 'HIGH';
  
  public const SEVERITY_MINIMAL = 'MINIMAL';
  protected $assessmentRecommendationsType = GoogleCloudApigeeV1SecurityAssessmentResultScoringResultAssessmentRecommendation::class;
  protected $assessmentRecommendationsDataType = 'map';
  
  public $dataUpdateTime;
  
  public $failedAssessmentPerWeight;
  
  public $score;
  
  public $severity;

  
  public function setAssessmentRecommendations($assessmentRecommendations)
  {
    $this->assessmentRecommendations = $assessmentRecommendations;
  }
  
  public function getAssessmentRecommendations()
  {
    return $this->assessmentRecommendations;
  }
  
  public function setDataUpdateTime($dataUpdateTime)
  {
    $this->dataUpdateTime = $dataUpdateTime;
  }
  
  public function getDataUpdateTime()
  {
    return $this->dataUpdateTime;
  }
  
  public function setFailedAssessmentPerWeight($failedAssessmentPerWeight)
  {
    $this->failedAssessmentPerWeight = $failedAssessmentPerWeight;
  }
  
  public function getFailedAssessmentPerWeight()
  {
    return $this->failedAssessmentPerWeight;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
}


class_alias(GoogleCloudApigeeV1SecurityAssessmentResultScoringResult::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityAssessmentResultScoringResult');
