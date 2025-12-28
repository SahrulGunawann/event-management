<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3BatchDeleteDocumentsMetadataIndividualBatchDeleteStatus extends \Google\Model
{
  protected $documentIdType = GoogleCloudDocumentaiV1beta3DocumentId::class;
  protected $documentIdDataType = '';
  protected $statusType = GoogleRpcStatus::class;
  protected $statusDataType = '';

  
  public function setDocumentId(GoogleCloudDocumentaiV1beta3DocumentId $documentId)
  {
    $this->documentId = $documentId;
  }
  
  public function getDocumentId()
  {
    return $this->documentId;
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


class_alias(GoogleCloudDocumentaiV1beta3BatchDeleteDocumentsMetadataIndividualBatchDeleteStatus::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3BatchDeleteDocumentsMetadataIndividualBatchDeleteStatus');
