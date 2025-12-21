<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3TrainProcessorVersionMetadataDatasetValidation extends \Google\Collection
{
  protected $collection_key = 'documentErrors';
  
  public $datasetErrorCount;
  protected $datasetErrorsType = GoogleRpcStatus::class;
  protected $datasetErrorsDataType = 'array';
  
  public $documentErrorCount;
  protected $documentErrorsType = GoogleRpcStatus::class;
  protected $documentErrorsDataType = 'array';

  
  public function setDatasetErrorCount($datasetErrorCount)
  {
    $this->datasetErrorCount = $datasetErrorCount;
  }
  
  public function getDatasetErrorCount()
  {
    return $this->datasetErrorCount;
  }
  
  public function setDatasetErrors($datasetErrors)
  {
    $this->datasetErrors = $datasetErrors;
  }
  
  public function getDatasetErrors()
  {
    return $this->datasetErrors;
  }
  
  public function setDocumentErrorCount($documentErrorCount)
  {
    $this->documentErrorCount = $documentErrorCount;
  }
  
  public function getDocumentErrorCount()
  {
    return $this->documentErrorCount;
  }
  
  public function setDocumentErrors($documentErrors)
  {
    $this->documentErrors = $documentErrors;
  }
  
  public function getDocumentErrors()
  {
    return $this->documentErrors;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3TrainProcessorVersionMetadataDatasetValidation::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3TrainProcessorVersionMetadataDatasetValidation');
