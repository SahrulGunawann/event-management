<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTextComponentModel extends \Google\Model
{
  public const PARTITION_PARTITION_TYPE_UNSPECIFIED = 'PARTITION_TYPE_UNSPECIFIED';
  
  public const PARTITION_PARTITION_ZERO = 'PARTITION_ZERO';
  
  public const PARTITION_PARTITION_REDUCED_HOMING = 'PARTITION_REDUCED_HOMING';
  
  public const PARTITION_PARTITION_JELLYFISH = 'PARTITION_JELLYFISH';
  
  public const PARTITION_PARTITION_CPU = 'PARTITION_CPU';
  
  public const PARTITION_PARTITION_CUSTOM_STORAGE_CPU = 'PARTITION_CUSTOM_STORAGE_CPU';
  public const SUBMODEL_TYPE_TEXT_MODEL_TYPE_UNSPECIFIED = 'TEXT_MODEL_TYPE_UNSPECIFIED';
  public const SUBMODEL_TYPE_TEXT_MODEL_TYPE_DEFAULT = 'TEXT_MODEL_TYPE_DEFAULT';
  public const SUBMODEL_TYPE_TEXT_MODEL_TYPE_META_ARCHITECT = 'TEXT_MODEL_TYPE_META_ARCHITECT';
  public const SUBMODEL_TYPE_TEXT_MODEL_TYPE_ATC = 'TEXT_MODEL_TYPE_ATC';
  public const SUBMODEL_TYPE_TEXT_MODEL_TYPE_CLARA2 = 'TEXT_MODEL_TYPE_CLARA2';
  public const SUBMODEL_TYPE_TEXT_MODEL_TYPE_CHATBASE = 'TEXT_MODEL_TYPE_CHATBASE';
  public const SUBMODEL_TYPE_TEXT_MODEL_TYPE_SAFT_SPAN_LABELING = 'TEXT_MODEL_TYPE_SAFT_SPAN_LABELING';
  
  public const SUBMODEL_TYPE_TEXT_MODEL_TYPE_TEXT_EXTRACTION = 'TEXT_MODEL_TYPE_TEXT_EXTRACTION';
  
  public const SUBMODEL_TYPE_TEXT_MODEL_TYPE_RELATIONSHIP_EXTRACTION = 'TEXT_MODEL_TYPE_RELATIONSHIP_EXTRACTION';
  
  public const SUBMODEL_TYPE_TEXT_MODEL_TYPE_COMPOSITE = 'TEXT_MODEL_TYPE_COMPOSITE';
  
  public const SUBMODEL_TYPE_TEXT_MODEL_TYPE_ALL_MODELS = 'TEXT_MODEL_TYPE_ALL_MODELS';
  
  public const SUBMODEL_TYPE_TEXT_MODEL_TYPE_BERT = 'TEXT_MODEL_TYPE_BERT';
  
  public const SUBMODEL_TYPE_TEXT_MODEL_TYPE_ENC_PALM = 'TEXT_MODEL_TYPE_ENC_PALM';
  
  public $batchPredictionModelGcsUri;
  
  public $onlinePredictionModelGcsUri;
  
  public $partition;
  protected $servingArtifactType = XPSModelArtifactItem::class;
  protected $servingArtifactDataType = '';
  
  public $servoModelName;
  
  public $submodelName;
  
  public $submodelType;
  
  public $tfRuntimeVersion;
  
  public $versionNumber;

  
  public function setBatchPredictionModelGcsUri($batchPredictionModelGcsUri)
  {
    $this->batchPredictionModelGcsUri = $batchPredictionModelGcsUri;
  }
  
  public function getBatchPredictionModelGcsUri()
  {
    return $this->batchPredictionModelGcsUri;
  }
  
  public function setOnlinePredictionModelGcsUri($onlinePredictionModelGcsUri)
  {
    $this->onlinePredictionModelGcsUri = $onlinePredictionModelGcsUri;
  }
  
  public function getOnlinePredictionModelGcsUri()
  {
    return $this->onlinePredictionModelGcsUri;
  }
  
  public function setPartition($partition)
  {
    $this->partition = $partition;
  }
  
  public function getPartition()
  {
    return $this->partition;
  }
  
  public function setServingArtifact(XPSModelArtifactItem $servingArtifact)
  {
    $this->servingArtifact = $servingArtifact;
  }
  
  public function getServingArtifact()
  {
    return $this->servingArtifact;
  }
  
  public function setServoModelName($servoModelName)
  {
    $this->servoModelName = $servoModelName;
  }
  
  public function getServoModelName()
  {
    return $this->servoModelName;
  }
  
  public function setSubmodelName($submodelName)
  {
    $this->submodelName = $submodelName;
  }
  
  public function getSubmodelName()
  {
    return $this->submodelName;
  }
  
  public function setSubmodelType($submodelType)
  {
    $this->submodelType = $submodelType;
  }
  
  public function getSubmodelType()
  {
    return $this->submodelType;
  }
  
  public function setTfRuntimeVersion($tfRuntimeVersion)
  {
    $this->tfRuntimeVersion = $tfRuntimeVersion;
  }
  
  public function getTfRuntimeVersion()
  {
    return $this->tfRuntimeVersion;
  }
  
  public function setVersionNumber($versionNumber)
  {
    $this->versionNumber = $versionNumber;
  }
  
  public function getVersionNumber()
  {
    return $this->versionNumber;
  }
}


class_alias(XPSTextComponentModel::class, 'Google_Service_CloudNaturalLanguage_XPSTextComponentModel');
