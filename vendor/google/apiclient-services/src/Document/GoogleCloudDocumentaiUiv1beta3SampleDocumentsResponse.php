<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3SampleDocumentsResponse extends \Google\Collection
{
  protected $collection_key = 'selectedDocuments';
  protected $sampleTestStatusType = GoogleRpcStatus::class;
  protected $sampleTestStatusDataType = '';
  protected $sampleTrainingStatusType = GoogleRpcStatus::class;
  protected $sampleTrainingStatusDataType = '';
  protected $selectedDocumentsType = GoogleCloudDocumentaiUiv1beta3SampleDocumentsResponseSelectedDocument::class;
  protected $selectedDocumentsDataType = 'array';

  
  public function setSampleTestStatus(GoogleRpcStatus $sampleTestStatus)
  {
    $this->sampleTestStatus = $sampleTestStatus;
  }
  
  public function getSampleTestStatus()
  {
    return $this->sampleTestStatus;
  }
  
  public function setSampleTrainingStatus(GoogleRpcStatus $sampleTrainingStatus)
  {
    $this->sampleTrainingStatus = $sampleTrainingStatus;
  }
  
  public function getSampleTrainingStatus()
  {
    return $this->sampleTrainingStatus;
  }
  
  public function setSelectedDocuments($selectedDocuments)
  {
    $this->selectedDocuments = $selectedDocuments;
  }
  
  public function getSelectedDocuments()
  {
    return $this->selectedDocuments;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3SampleDocumentsResponse::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3SampleDocumentsResponse');
