<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelDeploymentMonitoringBigQueryTable extends \Google\Model
{
  
  public const LOG_SOURCE_LOG_SOURCE_UNSPECIFIED = 'LOG_SOURCE_UNSPECIFIED';
  
  public const LOG_SOURCE_TRAINING = 'TRAINING';
  
  public const LOG_SOURCE_SERVING = 'SERVING';
  
  public const LOG_TYPE_LOG_TYPE_UNSPECIFIED = 'LOG_TYPE_UNSPECIFIED';
  
  public const LOG_TYPE_PREDICT = 'PREDICT';
  
  public const LOG_TYPE_EXPLAIN = 'EXPLAIN';
  
  public $bigqueryTablePath;
  
  public $logSource;
  
  public $logType;
  
  public $requestResponseLoggingSchemaVersion;

  
  public function setBigqueryTablePath($bigqueryTablePath)
  {
    $this->bigqueryTablePath = $bigqueryTablePath;
  }
  
  public function getBigqueryTablePath()
  {
    return $this->bigqueryTablePath;
  }
  
  public function setLogSource($logSource)
  {
    $this->logSource = $logSource;
  }
  
  public function getLogSource()
  {
    return $this->logSource;
  }
  
  public function setLogType($logType)
  {
    $this->logType = $logType;
  }
  
  public function getLogType()
  {
    return $this->logType;
  }
  
  public function setRequestResponseLoggingSchemaVersion($requestResponseLoggingSchemaVersion)
  {
    $this->requestResponseLoggingSchemaVersion = $requestResponseLoggingSchemaVersion;
  }
  
  public function getRequestResponseLoggingSchemaVersion()
  {
    return $this->requestResponseLoggingSchemaVersion;
  }
}


class_alias(GoogleCloudAiplatformV1ModelDeploymentMonitoringBigQueryTable::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelDeploymentMonitoringBigQueryTable');
