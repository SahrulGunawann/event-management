<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaBigQuerySource extends \Google\Model
{
  
  public $dataSchema;
  
  public $datasetId;
  
  public $gcsStagingDir;
  protected $partitionDateType = GoogleTypeDate::class;
  protected $partitionDateDataType = '';
  
  public $projectId;
  
  public $tableId;

  
  public function setDataSchema($dataSchema)
  {
    $this->dataSchema = $dataSchema;
  }
  
  public function getDataSchema()
  {
    return $this->dataSchema;
  }
  
  public function setDatasetId($datasetId)
  {
    $this->datasetId = $datasetId;
  }
  
  public function getDatasetId()
  {
    return $this->datasetId;
  }
  
  public function setGcsStagingDir($gcsStagingDir)
  {
    $this->gcsStagingDir = $gcsStagingDir;
  }
  
  public function getGcsStagingDir()
  {
    return $this->gcsStagingDir;
  }
  
  public function setPartitionDate(GoogleTypeDate $partitionDate)
  {
    $this->partitionDate = $partitionDate;
  }
  
  public function getPartitionDate()
  {
    return $this->partitionDate;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setTableId($tableId)
  {
    $this->tableId = $tableId;
  }
  
  public function getTableId()
  {
    return $this->tableId;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaBigQuerySource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaBigQuerySource');
