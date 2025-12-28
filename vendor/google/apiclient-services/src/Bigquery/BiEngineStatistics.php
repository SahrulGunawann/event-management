<?php


namespace Google\Service\Bigquery;

class BiEngineStatistics extends \Google\Collection
{
  
  public const ACCELERATION_MODE_BI_ENGINE_ACCELERATION_MODE_UNSPECIFIED = 'BI_ENGINE_ACCELERATION_MODE_UNSPECIFIED';
  
  public const ACCELERATION_MODE_BI_ENGINE_DISABLED = 'BI_ENGINE_DISABLED';
  
  public const ACCELERATION_MODE_PARTIAL_INPUT = 'PARTIAL_INPUT';
  
  public const ACCELERATION_MODE_FULL_INPUT = 'FULL_INPUT';
  
  public const ACCELERATION_MODE_FULL_QUERY = 'FULL_QUERY';
  
  public const BI_ENGINE_MODE_ACCELERATION_MODE_UNSPECIFIED = 'ACCELERATION_MODE_UNSPECIFIED';
  
  public const BI_ENGINE_MODE_DISABLED = 'DISABLED';
  
  public const BI_ENGINE_MODE_PARTIAL = 'PARTIAL';
  
  public const BI_ENGINE_MODE_FULL = 'FULL';
  protected $collection_key = 'biEngineReasons';
  
  public $accelerationMode;
  
  public $biEngineMode;
  protected $biEngineReasonsType = BiEngineReason::class;
  protected $biEngineReasonsDataType = 'array';

  
  public function setAccelerationMode($accelerationMode)
  {
    $this->accelerationMode = $accelerationMode;
  }
  
  public function getAccelerationMode()
  {
    return $this->accelerationMode;
  }
  
  public function setBiEngineMode($biEngineMode)
  {
    $this->biEngineMode = $biEngineMode;
  }
  
  public function getBiEngineMode()
  {
    return $this->biEngineMode;
  }
  
  public function setBiEngineReasons($biEngineReasons)
  {
    $this->biEngineReasons = $biEngineReasons;
  }
  
  public function getBiEngineReasons()
  {
    return $this->biEngineReasons;
  }
}


class_alias(BiEngineStatistics::class, 'Google_Service_Bigquery_BiEngineStatistics');
