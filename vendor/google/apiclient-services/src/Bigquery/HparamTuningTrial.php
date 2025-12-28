<?php


namespace Google\Service\Bigquery;

class HparamTuningTrial extends \Google\Model
{
  
  public const STATUS_TRIAL_STATUS_UNSPECIFIED = 'TRIAL_STATUS_UNSPECIFIED';
  
  public const STATUS_NOT_STARTED = 'NOT_STARTED';
  
  public const STATUS_RUNNING = 'RUNNING';
  
  public const STATUS_SUCCEEDED = 'SUCCEEDED';
  
  public const STATUS_FAILED = 'FAILED';
  
  public const STATUS_INFEASIBLE = 'INFEASIBLE';
  
  public const STATUS_STOPPED_EARLY = 'STOPPED_EARLY';
  
  public $endTimeMs;
  
  public $errorMessage;
  
  public $evalLoss;
  protected $evaluationMetricsType = EvaluationMetrics::class;
  protected $evaluationMetricsDataType = '';
  protected $hparamTuningEvaluationMetricsType = EvaluationMetrics::class;
  protected $hparamTuningEvaluationMetricsDataType = '';
  protected $hparamsType = TrainingOptions::class;
  protected $hparamsDataType = '';
  
  public $startTimeMs;
  
  public $status;
  
  public $trainingLoss;
  
  public $trialId;

  
  public function setEndTimeMs($endTimeMs)
  {
    $this->endTimeMs = $endTimeMs;
  }
  
  public function getEndTimeMs()
  {
    return $this->endTimeMs;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  public function setEvalLoss($evalLoss)
  {
    $this->evalLoss = $evalLoss;
  }
  public function getEvalLoss()
  {
    return $this->evalLoss;
  }
  
  public function setEvaluationMetrics(EvaluationMetrics $evaluationMetrics)
  {
    $this->evaluationMetrics = $evaluationMetrics;
  }
  
  public function getEvaluationMetrics()
  {
    return $this->evaluationMetrics;
  }
  
  public function setHparamTuningEvaluationMetrics(EvaluationMetrics $hparamTuningEvaluationMetrics)
  {
    $this->hparamTuningEvaluationMetrics = $hparamTuningEvaluationMetrics;
  }
  
  public function getHparamTuningEvaluationMetrics()
  {
    return $this->hparamTuningEvaluationMetrics;
  }
  
  public function setHparams(TrainingOptions $hparams)
  {
    $this->hparams = $hparams;
  }
  
  public function getHparams()
  {
    return $this->hparams;
  }
  
  public function setStartTimeMs($startTimeMs)
  {
    $this->startTimeMs = $startTimeMs;
  }
  
  public function getStartTimeMs()
  {
    return $this->startTimeMs;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  public function setTrainingLoss($trainingLoss)
  {
    $this->trainingLoss = $trainingLoss;
  }
  public function getTrainingLoss()
  {
    return $this->trainingLoss;
  }
  
  public function setTrialId($trialId)
  {
    $this->trialId = $trialId;
  }
  
  public function getTrialId()
  {
    return $this->trialId;
  }
}


class_alias(HparamTuningTrial::class, 'Google_Service_Bigquery_HparamTuningTrial');
