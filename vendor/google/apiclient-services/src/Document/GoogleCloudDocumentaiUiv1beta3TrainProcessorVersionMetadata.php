<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3TrainProcessorVersionMetadata extends \Google\Model
{
  protected $commonMetadataType = GoogleCloudDocumentaiUiv1beta3CommonOperationMetadata::class;
  protected $commonMetadataDataType = '';
  protected $testDatasetValidationType = GoogleCloudDocumentaiUiv1beta3TrainProcessorVersionMetadataDatasetValidation::class;
  protected $testDatasetValidationDataType = '';
  protected $trainingDatasetValidationType = GoogleCloudDocumentaiUiv1beta3TrainProcessorVersionMetadataDatasetValidation::class;
  protected $trainingDatasetValidationDataType = '';

  
  public function setCommonMetadata(GoogleCloudDocumentaiUiv1beta3CommonOperationMetadata $commonMetadata)
  {
    $this->commonMetadata = $commonMetadata;
  }
  
  public function getCommonMetadata()
  {
    return $this->commonMetadata;
  }
  
  public function setTestDatasetValidation(GoogleCloudDocumentaiUiv1beta3TrainProcessorVersionMetadataDatasetValidation $testDatasetValidation)
  {
    $this->testDatasetValidation = $testDatasetValidation;
  }
  
  public function getTestDatasetValidation()
  {
    return $this->testDatasetValidation;
  }
  
  public function setTrainingDatasetValidation(GoogleCloudDocumentaiUiv1beta3TrainProcessorVersionMetadataDatasetValidation $trainingDatasetValidation)
  {
    $this->trainingDatasetValidation = $trainingDatasetValidation;
  }
  
  public function getTrainingDatasetValidation()
  {
    return $this->trainingDatasetValidation;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3TrainProcessorVersionMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3TrainProcessorVersionMetadata');
