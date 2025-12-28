<?php


namespace Google\Service\Compute;

class BackendServiceLogConfig extends \Google\Collection
{
  
  public const OPTIONAL_MODE_CUSTOM = 'CUSTOM';
  
  public const OPTIONAL_MODE_EXCLUDE_ALL_OPTIONAL = 'EXCLUDE_ALL_OPTIONAL';
  
  public const OPTIONAL_MODE_INCLUDE_ALL_OPTIONAL = 'INCLUDE_ALL_OPTIONAL';
  protected $collection_key = 'optionalFields';
  
  public $enable;
  
  public $optionalFields;
  
  public $optionalMode;
  
  public $sampleRate;

  
  public function setEnable($enable)
  {
    $this->enable = $enable;
  }
  
  public function getEnable()
  {
    return $this->enable;
  }
  
  public function setOptionalFields($optionalFields)
  {
    $this->optionalFields = $optionalFields;
  }
  
  public function getOptionalFields()
  {
    return $this->optionalFields;
  }
  
  public function setOptionalMode($optionalMode)
  {
    $this->optionalMode = $optionalMode;
  }
  
  public function getOptionalMode()
  {
    return $this->optionalMode;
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


class_alias(BackendServiceLogConfig::class, 'Google_Service_Compute_BackendServiceLogConfig');
