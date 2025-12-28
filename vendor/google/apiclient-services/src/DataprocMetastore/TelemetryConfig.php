<?php


namespace Google\Service\DataprocMetastore;

class TelemetryConfig extends \Google\Model
{
  
  public $logFormat;

  
  public function setLogFormat($logFormat)
  {
    $this->logFormat = $logFormat;
  }
  
  public function getLogFormat()
  {
    return $this->logFormat;
  }
}


class_alias(TelemetryConfig::class, 'Google_Service_DataprocMetastore_TelemetryConfig');
