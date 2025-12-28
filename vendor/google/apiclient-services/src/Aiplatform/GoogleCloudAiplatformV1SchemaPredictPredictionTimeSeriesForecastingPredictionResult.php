<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPredictPredictionTimeSeriesForecastingPredictionResult extends \Google\Collection
{
  protected $collection_key = 'quantileValues';
  
  public $quantilePredictions;
  
  public $quantileValues;
  protected $tftFeatureImportanceType = GoogleCloudAiplatformV1SchemaPredictPredictionTftFeatureImportance::class;
  protected $tftFeatureImportanceDataType = '';
  
  public $value;

  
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
  
  public function setTftFeatureImportance(GoogleCloudAiplatformV1SchemaPredictPredictionTftFeatureImportance $tftFeatureImportance)
  {
    $this->tftFeatureImportance = $tftFeatureImportance;
  }
  
  public function getTftFeatureImportance()
  {
    return $this->tftFeatureImportance;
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


class_alias(GoogleCloudAiplatformV1SchemaPredictPredictionTimeSeriesForecastingPredictionResult::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPredictPredictionTimeSeriesForecastingPredictionResult');
