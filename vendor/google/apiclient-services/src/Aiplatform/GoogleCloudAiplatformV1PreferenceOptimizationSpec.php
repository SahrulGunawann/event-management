<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PreferenceOptimizationSpec extends \Google\Model
{
  
  public $exportLastCheckpointOnly;
  protected $hyperParametersType = GoogleCloudAiplatformV1PreferenceOptimizationHyperParameters::class;
  protected $hyperParametersDataType = '';
  
  public $trainingDatasetUri;
  
  public $validationDatasetUri;

  
  public function setExportLastCheckpointOnly($exportLastCheckpointOnly)
  {
    $this->exportLastCheckpointOnly = $exportLastCheckpointOnly;
  }
  
  public function getExportLastCheckpointOnly()
  {
    return $this->exportLastCheckpointOnly;
  }
  
  public function setHyperParameters(GoogleCloudAiplatformV1PreferenceOptimizationHyperParameters $hyperParameters)
  {
    $this->hyperParameters = $hyperParameters;
  }
  
  public function getHyperParameters()
  {
    return $this->hyperParameters;
  }
  
  public function setTrainingDatasetUri($trainingDatasetUri)
  {
    $this->trainingDatasetUri = $trainingDatasetUri;
  }
  
  public function getTrainingDatasetUri()
  {
    return $this->trainingDatasetUri;
  }
  
  public function setValidationDatasetUri($validationDatasetUri)
  {
    $this->validationDatasetUri = $validationDatasetUri;
  }
  
  public function getValidationDatasetUri()
  {
    return $this->validationDatasetUri;
  }
}


class_alias(GoogleCloudAiplatformV1PreferenceOptimizationSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PreferenceOptimizationSpec');
