<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3ExportDocumentsMetadataIndividualExportStatus extends \Google\Model
{
  protected $documentIdType = GoogleCloudDocumentaiUiv1beta3DocumentId::class;
  protected $documentIdDataType = '';
  
  public $outputGcsDestination;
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
  
  public function setOutputGcsDestination($outputGcsDestination)
  {
    $this->outputGcsDestination = $outputGcsDestination;
  }
  
  public function getOutputGcsDestination()
  {
    return $this->outputGcsDestination;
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


class_alias(GoogleCloudDocumentaiUiv1beta3ExportDocumentsMetadataIndividualExportStatus::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3ExportDocumentsMetadataIndividualExportStatus');
