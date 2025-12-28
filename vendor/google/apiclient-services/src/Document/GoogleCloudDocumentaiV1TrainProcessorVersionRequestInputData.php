<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1TrainProcessorVersionRequestInputData extends \Google\Model
{
  protected $testDocumentsType = GoogleCloudDocumentaiV1BatchDocumentsInputConfig::class;
  protected $testDocumentsDataType = '';
  protected $trainingDocumentsType = GoogleCloudDocumentaiV1BatchDocumentsInputConfig::class;
  protected $trainingDocumentsDataType = '';

  
  public function setTestDocuments(GoogleCloudDocumentaiV1BatchDocumentsInputConfig $testDocuments)
  {
    $this->testDocuments = $testDocuments;
  }
  
  public function getTestDocuments()
  {
    return $this->testDocuments;
  }
  
  public function setTrainingDocuments(GoogleCloudDocumentaiV1BatchDocumentsInputConfig $trainingDocuments)
  {
    $this->trainingDocuments = $trainingDocuments;
  }
  
  public function getTrainingDocuments()
  {
    return $this->trainingDocuments;
  }
}


class_alias(GoogleCloudDocumentaiV1TrainProcessorVersionRequestInputData::class, 'Google_Service_Document_GoogleCloudDocumentaiV1TrainProcessorVersionRequestInputData');
