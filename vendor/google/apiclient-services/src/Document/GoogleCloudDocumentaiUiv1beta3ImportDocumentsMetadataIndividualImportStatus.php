<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3ImportDocumentsMetadataIndividualImportStatus extends \Google\Model
{
  
  public $inputGcsSource;
  protected $outputDocumentIdType = GoogleCloudDocumentaiUiv1beta3DocumentId::class;
  protected $outputDocumentIdDataType = '';
  
  public $outputGcsDestination;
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
  
  public function setOutputDocumentId(GoogleCloudDocumentaiUiv1beta3DocumentId $outputDocumentId)
  {
    $this->outputDocumentId = $outputDocumentId;
  }
  
  public function getOutputDocumentId()
  {
    return $this->outputDocumentId;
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


class_alias(GoogleCloudDocumentaiUiv1beta3ImportDocumentsMetadataIndividualImportStatus::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3ImportDocumentsMetadataIndividualImportStatus');
