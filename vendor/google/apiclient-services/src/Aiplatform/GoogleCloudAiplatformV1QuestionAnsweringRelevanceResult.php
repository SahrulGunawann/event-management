<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1QuestionAnsweringRelevanceResult extends \Google\Model
{
  
  public $confidence;
  
  public $explanation;
  
  public $score;

  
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
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
}


class_alias(GoogleCloudAiplatformV1QuestionAnsweringRelevanceResult::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1QuestionAnsweringRelevanceResult');
