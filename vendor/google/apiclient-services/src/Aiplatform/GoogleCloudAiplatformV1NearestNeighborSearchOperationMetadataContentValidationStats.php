<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NearestNeighborSearchOperationMetadataContentValidationStats extends \Google\Collection
{
  protected $collection_key = 'partialErrors';
  
  public $invalidRecordCount;
  
  public $invalidSparseRecordCount;
  protected $partialErrorsType = GoogleCloudAiplatformV1NearestNeighborSearchOperationMetadataRecordError::class;
  protected $partialErrorsDataType = 'array';
  
  public $sourceGcsUri;
  
  public $validRecordCount;
  
  public $validSparseRecordCount;

  
  public function setInvalidRecordCount($invalidRecordCount)
  {
    $this->invalidRecordCount = $invalidRecordCount;
  }
  
  public function getInvalidRecordCount()
  {
    return $this->invalidRecordCount;
  }
  
  public function setInvalidSparseRecordCount($invalidSparseRecordCount)
  {
    $this->invalidSparseRecordCount = $invalidSparseRecordCount;
  }
  
  public function getInvalidSparseRecordCount()
  {
    return $this->invalidSparseRecordCount;
  }
  
  public function setPartialErrors($partialErrors)
  {
    $this->partialErrors = $partialErrors;
  }
  
  public function getPartialErrors()
  {
    return $this->partialErrors;
  }
  
  public function setSourceGcsUri($sourceGcsUri)
  {
    $this->sourceGcsUri = $sourceGcsUri;
  }
  
  public function getSourceGcsUri()
  {
    return $this->sourceGcsUri;
  }
  
  public function setValidRecordCount($validRecordCount)
  {
    $this->validRecordCount = $validRecordCount;
  }
  
  public function getValidRecordCount()
  {
    return $this->validRecordCount;
  }
  
  public function setValidSparseRecordCount($validSparseRecordCount)
  {
    $this->validSparseRecordCount = $validSparseRecordCount;
  }
  
  public function getValidSparseRecordCount()
  {
    return $this->validSparseRecordCount;
  }
}


class_alias(GoogleCloudAiplatformV1NearestNeighborSearchOperationMetadataContentValidationStats::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NearestNeighborSearchOperationMetadataContentValidationStats');
