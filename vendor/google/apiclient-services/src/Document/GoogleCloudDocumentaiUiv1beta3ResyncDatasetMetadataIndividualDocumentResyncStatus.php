<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3ResyncDatasetMetadataIndividualDocumentResyncStatus extends \Google\Model
{
  
  public const DOCUMENT_INCONSISTENCY_TYPE_DOCUMENT_INCONSISTENCY_TYPE_UNSPECIFIED = 'DOCUMENT_INCONSISTENCY_TYPE_UNSPECIFIED';
  
  public const DOCUMENT_INCONSISTENCY_TYPE_DOCUMENT_INCONSISTENCY_TYPE_INVALID_DOCPROTO = 'DOCUMENT_INCONSISTENCY_TYPE_INVALID_DOCPROTO';
  
  public const DOCUMENT_INCONSISTENCY_TYPE_DOCUMENT_INCONSISTENCY_TYPE_MISMATCHED_METADATA = 'DOCUMENT_INCONSISTENCY_TYPE_MISMATCHED_METADATA';
  
  public const DOCUMENT_INCONSISTENCY_TYPE_DOCUMENT_INCONSISTENCY_TYPE_NO_PAGE_IMAGE = 'DOCUMENT_INCONSISTENCY_TYPE_NO_PAGE_IMAGE';
  protected $documentIdType = GoogleCloudDocumentaiUiv1beta3DocumentId::class;
  protected $documentIdDataType = '';
  
  public $documentInconsistencyType;
  protected $statusType = GoogleRpcStatus::class;
  protected $statusDataType = '';

  
  public function setDocumentId(GoogleCloudDocumentaiUiv1beta3DocumentId $documentId)
  {
    $this->documentId = $documentId;
  }
  
  public function getDocumentId()
  {
    return $this->documentId;
  }
  
  public function setDocumentInconsistencyType($documentInconsistencyType)
  {
    $this->documentInconsistencyType = $documentInconsistencyType;
  }
  
  public function getDocumentInconsistencyType()
  {
    return $this->documentInconsistencyType;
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


class_alias(GoogleCloudDocumentaiUiv1beta3ResyncDatasetMetadataIndividualDocumentResyncStatus::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3ResyncDatasetMetadataIndividualDocumentResyncStatus');
