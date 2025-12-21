<?php


namespace Google\Service\Bigquery;

class ModelReference extends \Google\Model
{
  
  public $datasetId;
  
  public $modelId;
  
  public $projectId;

  
  public function setDatasetId($datasetId)
  {
    $this->datasetId = $datasetId;
  }
  
  public function getDatasetId()
  {
    return $this->datasetId;
  }
  
  public function setModelId($modelId)
  {
    $this->modelId = $modelId;
  }
  
  public function getModelId()
  {
    return $this->modelId;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
}


class_alias(ModelReference::class, 'Google_Service_Bigquery_ModelReference');
