<?php


namespace Google\Service\CloudRedis;

class ExportInstanceRequest extends \Google\Model
{
  protected $outputConfigType = OutputConfig::class;
  protected $outputConfigDataType = '';

  
  public function setOutputConfig(OutputConfig $outputConfig)
  {
    $this->outputConfig = $outputConfig;
  }
  
  public function getOutputConfig()
  {
    return $this->outputConfig;
  }
}


class_alias(ExportInstanceRequest::class, 'Google_Service_CloudRedis_ExportInstanceRequest');
