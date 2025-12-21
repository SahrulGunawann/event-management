<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3ResyncDatasetMetadata extends \Google\Collection
{
  protected $collection_key = 'individualDocumentResyncStatuses';
  protected $commonMetadataType = GoogleCloudDocumentaiUiv1beta3CommonOperationMetadata::class;
  protected $commonMetadataDataType = '';
  protected $datasetResyncStatusesType = GoogleCloudDocumentaiUiv1beta3ResyncDatasetMetadataDatasetResyncStatus::class;
  protected $datasetResyncStatusesDataType = 'array';
  protected $individualDocumentResyncStatusesType = GoogleCloudDocumentaiUiv1beta3ResyncDatasetMetadataIndividualDocumentResyncStatus::class;
  protected $individualDocumentResyncStatusesDataType = 'array';

  
  public function setCommonMetadata(GoogleCloudDocumentaiUiv1beta3CommonOperationMetadata $commonMetadata)
  {
    $this->commonMetadata = $commonMetadata;
  }
  
  public function getCommonMetadata()
  {
    return $this->commonMetadata;
  }
  
  public function setDatasetResyncStatuses($datasetResyncStatuses)
  {
    $this->datasetResyncStatuses = $datasetResyncStatuses;
  }
  
  public function getDatasetResyncStatuses()
  {
    return $this->datasetResyncStatuses;
  }
  
  public function setIndividualDocumentResyncStatuses($individualDocumentResyncStatuses)
  {
    $this->individualDocumentResyncStatuses = $individualDocumentResyncStatuses;
  }
  
  public function getIndividualDocumentResyncStatuses()
  {
    return $this->individualDocumentResyncStatuses;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3ResyncDatasetMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3ResyncDatasetMetadata');
