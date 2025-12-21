<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPredictPredictionTftFeatureImportance extends \Google\Collection
{
  protected $collection_key = 'horizonWeights';
  
  public $attributeColumns;
  
  public $attributeWeights;
  
  public $contextColumns;
  
  public $contextWeights;
  
  public $horizonColumns;
  
  public $horizonWeights;

  
  public function setAttributeColumns($attributeColumns)
  {
    $this->attributeColumns = $attributeColumns;
  }
  
  public function getAttributeColumns()
  {
    return $this->attributeColumns;
  }
  
  public function setAttributeWeights($attributeWeights)
  {
    $this->attributeWeights = $attributeWeights;
  }
  
  public function getAttributeWeights()
  {
    return $this->attributeWeights;
  }
  
  public function setContextColumns($contextColumns)
  {
    $this->contextColumns = $contextColumns;
  }
  
  public function getContextColumns()
  {
    return $this->contextColumns;
  }
  
  public function setContextWeights($contextWeights)
  {
    $this->contextWeights = $contextWeights;
  }
  
  public function getContextWeights()
  {
    return $this->contextWeights;
  }
  
  public function setHorizonColumns($horizonColumns)
  {
    $this->horizonColumns = $horizonColumns;
  }
  
  public function getHorizonColumns()
  {
    return $this->horizonColumns;
  }
  
  public function setHorizonWeights($horizonWeights)
  {
    $this->horizonWeights = $horizonWeights;
  }
  
  public function getHorizonWeights()
  {
    return $this->horizonWeights;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPredictPredictionTftFeatureImportance::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPredictPredictionTftFeatureImportance');
