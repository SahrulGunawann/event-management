<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3ImportDocumentsMetadataImportConfigValidationResult extends \Google\Model
{
  
  public $inputGcsSource;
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
  
  public function setStatus(GoogleRpcStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3ImportDocumentsMetadataImportConfigValidationResult::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3ImportDocumentsMetadataImportConfigValidationResult');
