<?php


namespace Google\Service\NetworkServices;

class WasmPluginLogConfig extends \Google\Model
{
  
  public const MIN_LOG_LEVEL_LOG_LEVEL_UNSPECIFIED = 'LOG_LEVEL_UNSPECIFIED';
  
  public const MIN_LOG_LEVEL_TRACE = 'TRACE';
  
  public const MIN_LOG_LEVEL_DEBUG = 'DEBUG';
  
  public const MIN_LOG_LEVEL_INFO = 'INFO';
  
  public const MIN_LOG_LEVEL_WARN = 'WARN';
  
  public const MIN_LOG_LEVEL_ERROR = 'ERROR';
  
  public const MIN_LOG_LEVEL_CRITICAL = 'CRITICAL';
  
  public $enable;
  
  public $minLogLevel;
  
  public $sampleRate;

  
  public function setEnable($enable)
  {
    $this->enable = $enable;
  }
  
  public function getEnable()
  {
    return $this->enable;
  }
  
  public function setMinLogLevel($minLogLevel)
  {
    $this->minLogLevel = $minLogLevel;
  }
  
  public function getMinLogLevel()
  {
    return $this->minLogLevel;
  }
  
  public function setSampleRate($sampleRate)
  {
    $this->sampleRate = $sampleRate;
  }
  
  public function getSampleRate()
  {
    return $this->sampleRate;
  }
}


class_alias(WasmPluginLogConfig::class, 'Google_Service_NetworkServices_WasmPluginLogConfig');
