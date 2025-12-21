<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1Job extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_QUEUED = 'QUEUED';
  
  public const STATE_PREPARING = 'PREPARING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_CANCELLING = 'CANCELLING';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public $createTime;
  
  public $endTime;
  
  public $errorMessage;
  
  public $etag;
  
  public $jobId;
  
  public $jobPosition;
  
  public $labels;
  protected $predictionInputType = GoogleCloudMlV1PredictionInput::class;
  protected $predictionInputDataType = '';
  protected $predictionOutputType = GoogleCloudMlV1PredictionOutput::class;
  protected $predictionOutputDataType = '';
  
  public $startTime;
  
  public $state;
  protected $trainingInputType = GoogleCloudMlV1TrainingInput::class;
  protected $trainingInputDataType = '';
  protected $trainingOutputType = GoogleCloudMlV1TrainingOutput::class;
  protected $trainingOutputDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setJobId($jobId)
  {
    $this->jobId = $jobId;
  }
  
  public function getJobId()
  {
    return $this->jobId;
  }
  
  public function setJobPosition($jobPosition)
  {
    $this->jobPosition = $jobPosition;
  }
  
  public function getJobPosition()
  {
    return $this->jobPosition;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setPredictionInput(GoogleCloudMlV1PredictionInput $predictionInput)
  {
    $this->predictionInput = $predictionInput;
  }
  
  public function getPredictionInput()
  {
    return $this->predictionInput;
  }
  
  public function setPredictionOutput(GoogleCloudMlV1PredictionOutput $predictionOutput)
  {
    $this->predictionOutput = $predictionOutput;
  }
  
  public function getPredictionOutput()
  {
    return $this->predictionOutput;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTrainingInput(GoogleCloudMlV1TrainingInput $trainingInput)
  {
    $this->trainingInput = $trainingInput;
  }
  
  public function getTrainingInput()
  {
    return $this->trainingInput;
  }
  
  public function setTrainingOutput(GoogleCloudMlV1TrainingOutput $trainingOutput)
  {
    $this->trainingOutput = $trainingOutput;
  }
  
  public function getTrainingOutput()
  {
    return $this->trainingOutput;
  }
}


class_alias(GoogleCloudMlV1Job::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1Job');
