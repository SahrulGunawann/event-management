<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PairwiseQuestionAnsweringQualityResult extends \Google\Model
{
  
  public const PAIRWISE_CHOICE_PAIRWISE_CHOICE_UNSPECIFIED = 'PAIRWISE_CHOICE_UNSPECIFIED';
  
  public const PAIRWISE_CHOICE_BASELINE = 'BASELINE';
  
  public const PAIRWISE_CHOICE_CANDIDATE = 'CANDIDATE';
  
  public const PAIRWISE_CHOICE_TIE = 'TIE';
  
  public $confidence;
  
  public $explanation;
  
  public $pairwiseChoice;

  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setExplanation($explanation)
  {
    $this->explanation = $explanation;
  }
  
  public function getExplanation()
  {
    return $this->explanation;
  }
  
  public function setPairwiseChoice($pairwiseChoice)
  {
    $this->pairwiseChoice = $pairwiseChoice;
  }
  
  public function getPairwiseChoice()
  {
    return $this->pairwiseChoice;
  }
}


class_alias(GoogleCloudAiplatformV1PairwiseQuestionAnsweringQualityResult::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PairwiseQuestionAnsweringQualityResult');
