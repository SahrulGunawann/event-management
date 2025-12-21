<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3BatchDeleteDocumentsMetadata extends \Google\Collection
{
  protected $collection_key = 'individualBatchDeleteStatuses';
  protected $commonMetadataType = GoogleCloudDocumentaiUiv1beta3CommonOperationMetadata::class;
  protected $commonMetadataDataType = '';
  
  public $errorDocumentCount;
  protected $individualBatchDeleteStatusesType = GoogleCloudDocumentaiUiv1beta3BatchDeleteDocumentsMetadataIndividualBatchDeleteStatus::class;
  protected $individualBatchDeleteStatusesDataType = 'array';
  
  public $totalDocumentCount;

  
  public function setCommonMetadata(GoogleCloudDocumentaiUiv1beta3CommonOperationMetadata $commonMetadata)
  {
    $this->commonMetadata = $commonMetadata;
  }
  
  public function getCommonMetadata()
  {
    return $this->commonMetadata;
  }
  
  public function setErrorDocumentCount($errorDocumentCount)
  {
    $this->errorDocumentCount = $errorDocumentCount;
  }
  
  public function getErrorDocumentCount()
  {
    return $this->errorDocumentCount;
  }
  
  public function setIndividualBatchDeleteStatuses($individualBatchDeleteStatuses)
  {
    $this->individualBatchDeleteStatuses = $individualBatchDeleteStatuses;
  }
  
  public function getIndividualBatchDeleteStatuses()
  {
    return $this->individualBatchDeleteStatuses;
  }
  
  public function setTotalDocumentCount($totalDocumentCount)
  {
    $this->totalDocumentCount = $totalDocumentCount;
  }
  
  public function getTotalDocumentCount()
  {
    return $this->totalDocumentCount;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3BatchDeleteDocumentsMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3BatchDeleteDocumentsMetadata');
