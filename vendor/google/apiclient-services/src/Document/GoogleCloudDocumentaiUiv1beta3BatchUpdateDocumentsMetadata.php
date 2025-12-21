<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3BatchUpdateDocumentsMetadata extends \Google\Collection
{
  protected $collection_key = 'individualBatchUpdateStatuses';
  protected $commonMetadataType = GoogleCloudDocumentaiUiv1beta3CommonOperationMetadata::class;
  protected $commonMetadataDataType = '';
  protected $individualBatchUpdateStatusesType = GoogleCloudDocumentaiUiv1beta3BatchUpdateDocumentsMetadataIndividualBatchUpdateStatus::class;
  protected $individualBatchUpdateStatusesDataType = 'array';

  
  public function setCommonMetadata(GoogleCloudDocumentaiUiv1beta3CommonOperationMetadata $commonMetadata)
  {
    $this->commonMetadata = $commonMetadata;
  }
  
  public function getCommonMetadata()
  {
    return $this->commonMetadata;
  }
  
  public function setIndividualBatchUpdateStatuses($individualBatchUpdateStatuses)
  {
    $this->individualBatchUpdateStatuses = $individualBatchUpdateStatuses;
  }
  
  public function getIndividualBatchUpdateStatuses()
  {
    return $this->individualBatchUpdateStatuses;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3BatchUpdateDocumentsMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3BatchUpdateDocumentsMetadata');
