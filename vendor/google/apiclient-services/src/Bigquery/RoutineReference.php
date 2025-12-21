<?php


namespace Google\Service\Bigquery;

class RoutineReference extends \Google\Model
{
  
  public $datasetId;
  
  public $projectId;
  
  public $routineId;

  
  public function setDatasetId($datasetId)
  {
    $this->datasetId = $datasetId;
  }
  
  public function getDatasetId()
  {
    return $this->datasetId;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setRoutineId($routineId)
  {
    $this->routineId = $routineId;
  }
  
  public function getRoutineId()
  {
    return $this->routineId;
  }
}


class_alias(RoutineReference::class, 'Google_Service_Bigquery_RoutineReference');
