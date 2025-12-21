<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPredictPredictionTabularClassificationPredictionResult extends \Google\Collection
{
  protected $collection_key = 'scores';
  
  public $classes;
  
  public $scores;

  
  public function setClasses($classes)
  {
    $this->classes = $classes;
  }
  
  public function getClasses()
  {
    return $this->classes;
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


class_alias(GoogleCloudAiplatformV1SchemaPredictPredictionTabularClassificationPredictionResult::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPredictPredictionTabularClassificationPredictionResult');
