<?php


namespace Google\Service\Transcoder;

class Job extends \Google\Model
{
  
  public const MODE_PROCESSING_MODE_UNSPECIFIED = 'PROCESSING_MODE_UNSPECIFIED';
  
  public const MODE_PROCESSING_MODE_INTERACTIVE = 'PROCESSING_MODE_INTERACTIVE';
  
  public const MODE_PROCESSING_MODE_BATCH = 'PROCESSING_MODE_BATCH';
  
  public const OPTIMIZATION_OPTIMIZATION_STRATEGY_UNSPECIFIED = 'OPTIMIZATION_STRATEGY_UNSPECIFIED';
  
  public const OPTIMIZATION_AUTODETECT = 'AUTODETECT';
  
  public const OPTIMIZATION_DISABLED = 'DISABLED';
  
  public const STATE_PROCESSING_STATE_UNSPECIFIED = 'PROCESSING_STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public $batchModePriority;
  protected $configType = JobConfig::class;
  protected $configDataType = '';
  
  public $createTime;
  
  public $endTime;
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $fillContentGaps;
  
  public $inputUri;
  
  public $labels;
  
  public $mode;
  
  public $name;
  
  public $optimization;
  
  public $outputUri;
  
  public $startTime;
  
  public $state;
  
  public $templateId;
  
  public $ttlAfterCompletionDays;

  
  public function setBatchModePriority($batchModePriority)
  {
    $this->batchModePriority = $batchModePriority;
  }
  
  public function getBatchModePriority()
  {
    return $this->batchModePriority;
  }
  
  public function setConfig(JobConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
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
  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setFillContentGaps($fillContentGaps)
  {
    $this->fillContentGaps = $fillContentGaps;
  }
  
  public function getFillContentGaps()
  {
    return $this->fillContentGaps;
  }
  
  public function setInputUri($inputUri)
  {
    $this->inputUri = $inputUri;
  }
  
  public function getInputUri()
  {
    return $this->inputUri;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOptimization($optimization)
  {
    $this->optimization = $optimization;
  }
  
  public function getOptimization()
  {
    return $this->optimization;
  }
  
  public function setOutputUri($outputUri)
  {
    $this->outputUri = $outputUri;
  }
  
  public function getOutputUri()
  {
    return $this->outputUri;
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
  
  public function setTemplateId($templateId)
  {
    $this->templateId = $templateId;
  }
  
  public function getTemplateId()
  {
    return $this->templateId;
  }
  
  public function setTtlAfterCompletionDays($ttlAfterCompletionDays)
  {
    $this->ttlAfterCompletionDays = $ttlAfterCompletionDays;
  }
  
  public function getTtlAfterCompletionDays()
  {
    return $this->ttlAfterCompletionDays;
  }
}


class_alias(Job::class, 'Google_Service_Transcoder_Job');
