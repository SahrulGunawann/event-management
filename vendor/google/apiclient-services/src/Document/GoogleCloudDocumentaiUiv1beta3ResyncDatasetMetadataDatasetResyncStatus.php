<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3ResyncDatasetMetadataDatasetResyncStatus extends \Google\Model
{
  
  public const DATASET_INCONSISTENCY_TYPE_DATASET_INCONSISTENCY_TYPE_UNSPECIFIED = 'DATASET_INCONSISTENCY_TYPE_UNSPECIFIED';
  
  public const DATASET_INCONSISTENCY_TYPE_DATASET_INCONSISTENCY_TYPE_NO_STORAGE_MARKER = 'DATASET_INCONSISTENCY_TYPE_NO_STORAGE_MARKER';
  
  public $datasetInconsistencyType;
  protected $statusType = GoogleRpcStatus::class;
  protected $statusDataType = '';

  
  public function setDatasetInconsistencyType($datasetInconsistencyType)
  {
    $this->datasetInconsistencyType = $datasetInconsistencyType;
  }
  
  public function getDatasetInconsistencyType()
  {
    return $this->datasetInconsistencyType;
  }
  
  public function setStatus(GoogleRpcStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3ResyncDatasetMetadataDatasetResyncStatus::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3ResyncDatasetMetadataDatasetResyncStatus');
