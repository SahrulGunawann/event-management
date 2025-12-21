<?php


namespace Google\Service\DataFusion;

class LoggingConfig extends \Google\Model
{
  
  public $instanceCloudLoggingDisabled;

  
  public function setInstanceCloudLoggingDisabled($instanceCloudLoggingDisabled)
  {
    $this->instanceCloudLoggingDisabled = $instanceCloudLoggingDisabled;
  }
  
  public function getInstanceCloudLoggingDisabled()
  {
    return $this->instanceCloudLoggingDisabled;
  }
}


class_alias(LoggingConfig::class, 'Google_Service_DataFusion_LoggingConfig');
