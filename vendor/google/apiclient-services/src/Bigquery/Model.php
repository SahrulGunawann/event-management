<?php


namespace Google\Service\Bigquery;

class Model extends \Google\Collection
{
  
  public const MODEL_TYPE_MODEL_TYPE_UNSPECIFIED = 'MODEL_TYPE_UNSPECIFIED';
  
  public const MODEL_TYPE_LINEAR_REGRESSION = 'LINEAR_REGRESSION';
  
  public const MODEL_TYPE_LOGISTIC_REGRESSION = 'LOGISTIC_REGRESSION';
  
  public const MODEL_TYPE_KMEANS = 'KMEANS';
  
  public const MODEL_TYPE_MATRIX_FACTORIZATION = 'MATRIX_FACTORIZATION';
  
  public const MODEL_TYPE_DNN_CLASSIFIER = 'DNN_CLASSIFIER';
  
  public const MODEL_TYPE_TENSORFLOW = 'TENSORFLOW';
  
  public const MODEL_TYPE_DNN_REGRESSOR = 'DNN_REGRESSOR';
  
  public const MODEL_TYPE_XGBOOST = 'XGBOOST';
  
  public const MODEL_TYPE_BOOSTED_TREE_REGRESSOR = 'BOOSTED_TREE_REGRESSOR';
  
  public const MODEL_TYPE_BOOSTED_TREE_CLASSIFIER = 'BOOSTED_TREE_CLASSIFIER';
  
  public const MODEL_TYPE_ARIMA = 'ARIMA';
  
  public const MODEL_TYPE_AUTOML_REGRESSOR = 'AUTOML_REGRESSOR';
  
  public const MODEL_TYPE_AUTOML_CLASSIFIER = 'AUTOML_CLASSIFIER';
  
  public const MODEL_TYPE_PCA = 'PCA';
  
  public const MODEL_TYPE_DNN_LINEAR_COMBINED_CLASSIFIER = 'DNN_LINEAR_COMBINED_CLASSIFIER';
  
  public const MODEL_TYPE_DNN_LINEAR_COMBINED_REGRESSOR = 'DNN_LINEAR_COMBINED_REGRESSOR';
  
  public const MODEL_TYPE_AUTOENCODER = 'AUTOENCODER';
  
  public const MODEL_TYPE_ARIMA_PLUS = 'ARIMA_PLUS';
  
  public const MODEL_TYPE_ARIMA_PLUS_XREG = 'ARIMA_PLUS_XREG';
  
  public const MODEL_TYPE_RANDOM_FOREST_REGRESSOR = 'RANDOM_FOREST_REGRESSOR';
  
  public const MODEL_TYPE_RANDOM_FOREST_CLASSIFIER = 'RANDOM_FOREST_CLASSIFIER';
  
  public const MODEL_TYPE_TENSORFLOW_LITE = 'TENSORFLOW_LITE';
  
  public const MODEL_TYPE_ONNX = 'ONNX';
  
  public const MODEL_TYPE_TRANSFORM_ONLY = 'TRANSFORM_ONLY';
  
  public const MODEL_TYPE_CONTRIBUTION_ANALYSIS = 'CONTRIBUTION_ANALYSIS';
  protected $collection_key = 'transformColumns';
  
  public $bestTrialId;
  
  public $creationTime;
  
  public $defaultTrialId;
  
  public $description;
  protected $encryptionConfigurationType = EncryptionConfiguration::class;
  protected $encryptionConfigurationDataType = '';
  
  public $etag;
  
  public $expirationTime;
  protected $featureColumnsType = StandardSqlField::class;
  protected $featureColumnsDataType = 'array';
  
  public $friendlyName;
  protected $hparamSearchSpacesType = HparamSearchSpaces::class;
  protected $hparamSearchSpacesDataType = '';
  protected $hparamTrialsType = HparamTuningTrial::class;
  protected $hparamTrialsDataType = 'array';
  protected $labelColumnsType = StandardSqlField::class;
  protected $labelColumnsDataType = 'array';
  
  public $labels;
  
  public $lastModifiedTime;
  
  public $location;
  protected $modelReferenceType = ModelReference::class;
  protected $modelReferenceDataType = '';
  
  public $modelType;
  
  public $optimalTrialIds;
  protected $remoteModelInfoType = RemoteModelInfo::class;
  protected $remoteModelInfoDataType = '';
  protected $trainingRunsType = TrainingRun::class;
  protected $trainingRunsDataType = 'array';
  protected $transformColumnsType = TransformColumn::class;
  protected $transformColumnsDataType = 'array';

  
  public function setBestTrialId($bestTrialId)
  {
    $this->bestTrialId = $bestTrialId;
  }
  
  public function getBestTrialId()
  {
    return $this->bestTrialId;
  }
  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setDefaultTrialId($defaultTrialId)
  {
    $this->defaultTrialId = $defaultTrialId;
  }
  
  public function getDefaultTrialId()
  {
    return $this->defaultTrialId;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEncryptionConfiguration(EncryptionConfiguration $encryptionConfiguration)
  {
    $this->encryptionConfiguration = $encryptionConfiguration;
  }
  
  public function getEncryptionConfiguration()
  {
    return $this->encryptionConfiguration;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setExpirationTime($expirationTime)
  {
    $this->expirationTime = $expirationTime;
  }
  
  public function getExpirationTime()
  {
    return $this->expirationTime;
  }
  
  public function setFeatureColumns($featureColumns)
  {
    $this->featureColumns = $featureColumns;
  }
  
  public function getFeatureColumns()
  {
    return $this->featureColumns;
  }
  
  public function setFriendlyName($friendlyName)
  {
    $this->friendlyName = $friendlyName;
  }
  
  public function getFriendlyName()
  {
    return $this->friendlyName;
  }
  
  public function setHparamSearchSpaces(HparamSearchSpaces $hparamSearchSpaces)
  {
    $this->hparamSearchSpaces = $hparamSearchSpaces;
  }
  
  public function getHparamSearchSpaces()
  {
    return $this->hparamSearchSpaces;
  }
  
  public function setHparamTrials($hparamTrials)
  {
    $this->hparamTrials = $hparamTrials;
  }
  
  public function getHparamTrials()
  {
    return $this->hparamTrials;
  }
  
  public function setLabelColumns($labelColumns)
  {
    $this->labelColumns = $labelColumns;
  }
  
  public function getLabelColumns()
  {
    return $this->labelColumns;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLastModifiedTime($lastModifiedTime)
  {
    $this->lastModifiedTime = $lastModifiedTime;
  }
  
  public function getLastModifiedTime()
  {
    return $this->lastModifiedTime;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setModelReference(ModelReference $modelReference)
  {
    $this->modelReference = $modelReference;
  }
  
  public function getModelReference()
  {
    return $this->modelReference;
  }
  
  public function setModelType($modelType)
  {
    $this->modelType = $modelType;
  }
  
  public function getModelType()
  {
    return $this->modelType;
  }
  
  public function setOptimalTrialIds($optimalTrialIds)
  {
    $this->optimalTrialIds = $optimalTrialIds;
  }
  
  public function getOptimalTrialIds()
  {
    return $this->optimalTrialIds;
  }
  
  public function setRemoteModelInfo(RemoteModelInfo $remoteModelInfo)
  {
    $this->remoteModelInfo = $remoteModelInfo;
  }
  
  public function getRemoteModelInfo()
  {
    return $this->remoteModelInfo;
  }
  
  public function setTrainingRuns($trainingRuns)
  {
    $this->trainingRuns = $trainingRuns;
  }
  
  public function getTrainingRuns()
  {
    return $this->trainingRuns;
  }
  
  public function setTransformColumns($transformColumns)
  {
    $this->transformColumns = $transformColumns;
  }
  
  public function getTransformColumns()
  {
    return $this->transformColumns;
  }
}


class_alias(Model::class, 'Google_Service_Bigquery_Model');
