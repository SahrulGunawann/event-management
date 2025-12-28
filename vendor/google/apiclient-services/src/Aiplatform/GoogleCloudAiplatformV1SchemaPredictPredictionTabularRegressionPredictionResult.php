<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPredictPredictionTabularRegressionPredictionResult extends \Google\Collection
{
  protected $collection_key = 'quantileValues';
  
  public $lowerBound;
  
  public $quantilePredictions;
  
  public $quantileValues;
  
  public $upperBound;
  
  public $value;

  
  public function setLowerBound($lowerBound)
  {
    $this->lowerBound = $lowerBound;
  }
  
  public function getLowerBound()
  {
    return $this->lowerBound;
  }
  
  public function setQuantilePredictions($quantilePredictions)
  {
    $this->quantilePredictions = $quantilePredictions;
  }
  
  public function getQuantilePredictions()
  {
    return $this->quantilePredictions;
  }
  
  public function setQuantileValues($quantileValues)
  {
    $this->quantileValues = $quantileValues;
  }
  
  public function getQuantileValues()
  {
    return $this->quantileValues;
  }
  
  public function setUpperBound($upperBound)
  {
    $this->upperBound = $upperBound;
  }
  
  public function getUpperBound()
  {
    return $this->upperBound;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPredictPredictionTabularRegressionPredictionResult::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPredictPredictionTabularRegressionPredictionResult');
