<?php


namespace Google\Service\AnalyticsHub;

class DestinationDatasetReference extends \Google\Model
{
  
  public $datasetId;
  
  public $projectId;

  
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
}


class_alias(DestinationDatasetReference::class, 'Google_Service_AnalyticsHub_DestinationDatasetReference');
