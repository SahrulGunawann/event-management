<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutomlImageTrainingTunableParameter extends \Google\Model
{
  
  public const TRAINER_TYPE_TRAINER_TYPE_UNSPECIFIED = 'TRAINER_TYPE_UNSPECIFIED';
  public const TRAINER_TYPE_AUTOML_TRAINER = 'AUTOML_TRAINER';
  public const TRAINER_TYPE_MODEL_GARDEN_TRAINER = 'MODEL_GARDEN_TRAINER';
  
  public $checkpointName;
  
  public $datasetConfig;
  protected $studySpecType = GoogleCloudAiplatformV1StudySpec::class;
  protected $studySpecDataType = '';
  
  public $trainerConfig;
  
  public $trainerType;

  
  public function setCheckpointName($checkpointName)
  {
    $this->checkpointName = $checkpointName;
  }
  
  public function getCheckpointName()
  {
    return $this->checkpointName;
  }
  
  public function setDatasetConfig($datasetConfig)
  {
    $this->datasetConfig = $datasetConfig;
  }
  
  public function getDatasetConfig()
  {
    return $this->datasetConfig;
  }
  
  public function setStudySpec(GoogleCloudAiplatformV1StudySpec $studySpec)
  {
    $this->studySpec = $studySpec;
  }
  
  public function getStudySpec()
  {
    return $this->studySpec;
  }
  
  public function setTrainerConfig($trainerConfig)
  {
    $this->trainerConfig = $trainerConfig;
  }
  
  public function getTrainerConfig()
  {
    return $this->trainerConfig;
  }
  
  public function setTrainerType($trainerType)
  {
    $this->trainerType = $trainerType;
  }
  
  public function getTrainerType()
  {
    return $this->trainerType;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutomlImageTrainingTunableParameter::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutomlImageTrainingTunableParameter');
