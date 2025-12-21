<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaExecutionSnapshot extends \Google\Collection
{
  protected $collection_key = 'taskExecutionDetails';
  
  public $checkpointTaskNumber;
  protected $executionSnapshotMetadataType = GoogleCloudIntegrationsV1alphaExecutionSnapshotExecutionSnapshotMetadata::class;
  protected $executionSnapshotMetadataDataType = '';
  protected $paramsType = GoogleCloudIntegrationsV1alphaValueType::class;
  protected $paramsDataType = 'map';
  protected $taskExecutionDetailsType = GoogleCloudIntegrationsV1alphaTaskExecutionDetails::class;
  protected $taskExecutionDetailsDataType = 'array';

  
  public function setCheckpointTaskNumber($checkpointTaskNumber)
  {
    $this->checkpointTaskNumber = $checkpointTaskNumber;
  }
  
  public function getCheckpointTaskNumber()
  {
    return $this->checkpointTaskNumber;
  }
  
  public function setExecutionSnapshotMetadata(GoogleCloudIntegrationsV1alphaExecutionSnapshotExecutionSnapshotMetadata $executionSnapshotMetadata)
  {
    $this->executionSnapshotMetadata = $executionSnapshotMetadata;
  }
  
  public function getExecutionSnapshotMetadata()
  {
    return $this->executionSnapshotMetadata;
  }
  
  public function setParams($params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setTaskExecutionDetails($taskExecutionDetails)
  {
    $this->taskExecutionDetails = $taskExecutionDetails;
  }
  
  public function getTaskExecutionDetails()
  {
    return $this->taskExecutionDetails;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaExecutionSnapshot::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaExecutionSnapshot');
