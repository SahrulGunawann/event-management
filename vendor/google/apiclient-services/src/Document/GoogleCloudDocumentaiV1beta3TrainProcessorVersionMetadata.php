<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3TrainProcessorVersionMetadata extends \Google\Model
{
  protected $commonMetadataType = GoogleCloudDocumentaiV1beta3CommonOperationMetadata::class;
  protected $commonMetadataDataType = '';
  protected $testDatasetValidationType = GoogleCloudDocumentaiV1beta3TrainProcessorVersionMetadataDatasetValidation::class;
  protected $testDatasetValidationDataType = '';
  protected $trainingDatasetValidationType = GoogleCloudDocumentaiV1beta3TrainProcessorVersionMetadataDatasetValidation::class;
  protected $trainingDatasetValidationDataType = '';

  
  public function setCommonMetadata(GoogleCloudDocumentaiV1beta3CommonOperationMetadata $commonMetadata)
  {
    $this->commonMetadata = $commonMetadata;
  }
  
  public function getCommonMetadata()
  {
    return $this->commonMetadata;
  }
  
  public function setTestDatasetValidation(GoogleCloudDocumentaiV1beta3TrainProcessorVersionMetadataDatasetValidation $testDatasetValidation)
  {
    $this->testDatasetValidation = $testDatasetValidation;
  }
  
  public function getTestDatasetValidation()
  {
    return $this->testDatasetValidation;
  }
  
  public function setTrainingDatasetValidation(GoogleCloudDocumentaiV1beta3TrainProcessorVersionMetadataDatasetValidation $trainingDatasetValidation)
  {
    $this->trainingDatasetValidation = $trainingDatasetValidation;
  }
  
  public function getTrainingDatasetValidation()
  {
    return $this->trainingDatasetValidation;
  }
}


class_alias(GoogleCloudDocumentaiV1beta3TrainProcessorVersionMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3TrainProcessorVersionMetadata');
