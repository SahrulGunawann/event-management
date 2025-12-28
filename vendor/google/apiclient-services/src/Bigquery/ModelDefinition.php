<?php


namespace Google\Service\Bigquery;

class ModelDefinition extends \Google\Collection
{
  protected $collection_key = 'trainingRuns';
  protected $modelOptionsType = ModelDefinitionModelOptions::class;
  protected $modelOptionsDataType = '';
  protected $trainingRunsType = BqmlTrainingRun::class;
  protected $trainingRunsDataType = 'array';

  
  public function setModelOptions(ModelDefinitionModelOptions $modelOptions)
  {
    $this->modelOptions = $modelOptions;
  }
  
  public function getModelOptions()
  {
    return $this->modelOptions;
  }
  
  public function setTrainingRuns($trainingRuns)
  {
    $this->trainingRuns = $trainingRuns;
  }
  
  public function getTrainingRuns()
  {
    return $this->trainingRuns;
  }
}


class_alias(ModelDefinition::class, 'Google_Service_Bigquery_ModelDefinition');
