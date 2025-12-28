<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3ImportDocumentsMetadataIndividualImportStatus extends \Google\Model
{
  
  public $inputGcsSource;
  protected $outputDocumentIdType = GoogleCloudDocumentaiV1beta3DocumentId::class;
  protected $outputDocumentIdDataType = '';
  protected $statusType = GoogleRpcStatus::class;
  protected $statusDataType = '';

  
  public function setInputGcsSource($inputGcsSource)
  {
    $this->inputGcsSource = $inputGcsSource;
  }
  
  public function getInputGcsSource()
  {
    return $this->inputGcsSource;
  }
  
  public function setOutputDocumentId(GoogleCloudDocumentaiV1beta3DocumentId $outputDocumentId)
  {
    $this->outputDocumentId = $outputDocumentId;
  }
  
  public function getOutputDocumentId()
  {
    return $this->outputDocumentId;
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


class_alias(GoogleCloudDocumentaiV1beta3ImportDocumentsMetadataIndividualImportStatus::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3ImportDocumentsMetadataIndividualImportStatus');
