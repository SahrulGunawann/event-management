<?php


namespace Google\Service\Bigquery;

class MlStatistics extends \Google\Collection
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
  
  public const TRAINING_TYPE_TRAINING_TYPE_UNSPECIFIED = 'TRAINING_TYPE_UNSPECIFIED';
  
  public const TRAINING_TYPE_SINGLE_TRAINING = 'SINGLE_TRAINING';
  
  public const TRAINING_TYPE_HPARAM_TUNING = 'HPARAM_TUNING';
  protected $collection_key = 'iterationResults';
  protected $hparamTrialsType = HparamTuningTrial::class;
  protected $hparamTrialsDataType = 'array';
  protected $iterationResultsType = IterationResult::class;
  protected $iterationResultsDataType = 'array';
  
  public $maxIterations;
  
  public $modelType;
  
  public $trainingType;

  
  public function setHparamTrials($hparamTrials)
  {
    $this->hparamTrials = $hparamTrials;
  }
  
  public function getHparamTrials()
  {
    return $this->hparamTrials;
  }
  
  public function setIterationResults($iterationResults)
  {
    $this->iterationResults = $iterationResults;
  }
  
  public function getIterationResults()
  {
    return $this->iterationResults;
  }
  
  public function setMaxIterations($maxIterations)
  {
    $this->maxIterations = $maxIterations;
  }
  
  public function getMaxIterations()
  {
    return $this->maxIterations;
  }
  
  public function setModelType($modelType)
  {
    $this->modelType = $modelType;
  }
  
  public function getModelType()
  {
    return $this->modelType;
  }
  
  public function setTrainingType($trainingType)
  {
    $this->trainingType = $trainingType;
  }
  
  public function getTrainingType()
  {
    return $this->trainingType;
  }
}


class_alias(MlStatistics::class, 'Google_Service_Bigquery_MlStatistics');
