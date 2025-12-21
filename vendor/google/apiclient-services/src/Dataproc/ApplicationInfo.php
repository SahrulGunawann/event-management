<?php


namespace Google\Service\Dataproc;

class ApplicationInfo extends \Google\Collection
{
  public const APPLICATION_CONTEXT_INGESTION_STATUS_APPLICATION_CONTEXT_INGESTION_STATUS_UNSPECIFIED = 'APPLICATION_CONTEXT_INGESTION_STATUS_UNSPECIFIED';
  public const APPLICATION_CONTEXT_INGESTION_STATUS_APPLICATION_CONTEXT_INGESTION_STATUS_COMPLETED = 'APPLICATION_CONTEXT_INGESTION_STATUS_COMPLETED';
  public const QUANTILE_DATA_STATUS_QUANTILE_DATA_STATUS_UNSPECIFIED = 'QUANTILE_DATA_STATUS_UNSPECIFIED';
  public const QUANTILE_DATA_STATUS_QUANTILE_DATA_STATUS_COMPLETED = 'QUANTILE_DATA_STATUS_COMPLETED';
  public const QUANTILE_DATA_STATUS_QUANTILE_DATA_STATUS_FAILED = 'QUANTILE_DATA_STATUS_FAILED';
  protected $collection_key = 'attempts';
  
  public $applicationContextIngestionStatus;
  
  public $applicationId;
  protected $attemptsType = ApplicationAttemptInfo::class;
  protected $attemptsDataType = 'array';
  
  public $coresGranted;
  
  public $coresPerExecutor;
  
  public $maxCores;
  
  public $memoryPerExecutorMb;
  
  public $name;
  
  public $quantileDataStatus;

  
  public function setApplicationContextIngestionStatus($applicationContextIngestionStatus)
  {
    $this->applicationContextIngestionStatus = $applicationContextIngestionStatus;
  }
  
  public function getApplicationContextIngestionStatus()
  {
    return $this->applicationContextIngestionStatus;
  }
  
  public function setApplicationId($applicationId)
  {
    $this->applicationId = $applicationId;
  }
  
  public function getApplicationId()
  {
    return $this->applicationId;
  }
  
  public function setAttempts($attempts)
  {
    $this->attempts = $attempts;
  }
  
  public function getAttempts()
  {
    return $this->attempts;
  }
  
  public function setCoresGranted($coresGranted)
  {
    $this->coresGranted = $coresGranted;
  }
  
  public function getCoresGranted()
  {
    return $this->coresGranted;
  }
  
  public function setCoresPerExecutor($coresPerExecutor)
  {
    $this->coresPerExecutor = $coresPerExecutor;
  }
  
  public function getCoresPerExecutor()
  {
    return $this->coresPerExecutor;
  }
  
  public function setMaxCores($maxCores)
  {
    $this->maxCores = $maxCores;
  }
  
  public function getMaxCores()
  {
    return $this->maxCores;
  }
  
  public function setMemoryPerExecutorMb($memoryPerExecutorMb)
  {
    $this->memoryPerExecutorMb = $memoryPerExecutorMb;
  }
  
  public function getMemoryPerExecutorMb()
  {
    return $this->memoryPerExecutorMb;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setQuantileDataStatus($quantileDataStatus)
  {
    $this->quantileDataStatus = $quantileDataStatus;
  }
  
  public function getQuantileDataStatus()
  {
    return $this->quantileDataStatus;
  }
}


class_alias(ApplicationInfo::class, 'Google_Service_Dataproc_ApplicationInfo');
