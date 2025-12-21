<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CandidateResult extends \Google\Collection
{
  protected $collection_key = 'rubricVerdicts';
  
  public $additionalResults;
  
  public $candidate;
  
  public $explanation;
  
  public $metric;
  protected $rubricVerdictsType = GoogleCloudAiplatformV1RubricVerdict::class;
  protected $rubricVerdictsDataType = 'array';
  
  public $score;

  
  public function setAdditionalResults($additionalResults)
  {
    $this->additionalResults = $additionalResults;
  }
  
  public function getAdditionalResults()
  {
    return $this->additionalResults;
  }
  
  public function setCandidate($candidate)
  {
    $this->candidate = $candidate;
  }
  
  public function getCandidate()
  {
    return $this->candidate;
  }
  
  public function setExplanation($explanation)
  {
    $this->explanation = $explanation;
  }
  
  public function getExplanation()
  {
    return $this->explanation;
  }
  
  public function setMetric($metric)
  {
    $this->metric = $metric;
  }
  
  public function getMetric()
  {
    return $this->metric;
  }
  
  public function setRubricVerdicts($rubricVerdicts)
  {
    $this->rubricVerdicts = $rubricVerdicts;
  }
  
  public function getRubricVerdicts()
  {
    return $this->rubricVerdicts;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
}


class_alias(GoogleCloudAiplatformV1CandidateResult::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CandidateResult');
