<?php


namespace Google\Service\Bigquery;

class ModelDefinitionModelOptions extends \Google\Collection
{
  protected $collection_key = 'labels';
  
  public $labels;
  
  public $lossType;
  
  public $modelType;

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLossType($lossType)
  {
    $this->lossType = $lossType;
  }
  
  public function getLossType()
  {
    return $this->lossType;
  }
  
  public function setModelType($modelType)
  {
    $this->modelType = $modelType;
  }
  
  public function getModelType()
  {
    return $this->modelType;
  }
}


class_alias(ModelDefinitionModelOptions::class, 'Google_Service_Bigquery_ModelDefinitionModelOptions');
