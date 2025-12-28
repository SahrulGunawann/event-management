<?php


namespace Google\Service\Batch;

class LogsPolicy extends \Google\Model
{
  
  public const DESTINATION_DESTINATION_UNSPECIFIED = 'DESTINATION_UNSPECIFIED';
  
  public const DESTINATION_CLOUD_LOGGING = 'CLOUD_LOGGING';
  
  public const DESTINATION_PATH = 'PATH';
  protected $cloudLoggingOptionType = CloudLoggingOption::class;
  protected $cloudLoggingOptionDataType = '';
  
  public $destination;
  
  public $logsPath;

  
  public function setCloudLoggingOption(CloudLoggingOption $cloudLoggingOption)
  {
    $this->cloudLoggingOption = $cloudLoggingOption;
  }
  
  public function getCloudLoggingOption()
  {
    return $this->cloudLoggingOption;
  }
  
  public function setDestination($destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setLogsPath($logsPath)
  {
    $this->logsPath = $logsPath;
  }
  
  public function getLogsPath()
  {
    return $this->logsPath;
  }
}


class_alias(LogsPolicy::class, 'Google_Service_Batch_LogsPolicy');
