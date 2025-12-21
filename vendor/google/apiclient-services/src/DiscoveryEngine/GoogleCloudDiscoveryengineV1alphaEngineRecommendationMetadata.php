<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaEngineRecommendationMetadata extends \Google\Model
{
  
  public const DATA_STATE_DATA_STATE_UNSPECIFIED = 'DATA_STATE_UNSPECIFIED';
  
  public const DATA_STATE_DATA_OK = 'DATA_OK';
  
  public const DATA_STATE_DATA_ERROR = 'DATA_ERROR';
  
  public const SERVING_STATE_SERVING_STATE_UNSPECIFIED = 'SERVING_STATE_UNSPECIFIED';
  
  public const SERVING_STATE_INACTIVE = 'INACTIVE';
  
  public const SERVING_STATE_ACTIVE = 'ACTIVE';
  
  public const SERVING_STATE_TUNED = 'TUNED';
  
  public $dataState;
  
  public $lastTrainTime;
  
  public $lastTuneTime;
  
  public $servingState;
  
  public $tuningOperation;

  
  public function setDataState($dataState)
  {
    $this->dataState = $dataState;
  }
  
  public function getDataState()
  {
    return $this->dataState;
  }
  
  public function setLastTrainTime($lastTrainTime)
  {
    $this->lastTrainTime = $lastTrainTime;
  }
  
  public function getLastTrainTime()
  {
    return $this->lastTrainTime;
  }
  
  public function setLastTuneTime($lastTuneTime)
  {
    $this->lastTuneTime = $lastTuneTime;
  }
  
  public function getLastTuneTime()
  {
    return $this->lastTuneTime;
  }
  
  public function setServingState($servingState)
  {
    $this->servingState = $servingState;
  }
  
  public function getServingState()
  {
    return $this->servingState;
  }
  
  public function setTuningOperation($tuningOperation)
  {
    $this->tuningOperation = $tuningOperation;
  }
  
  public function getTuningOperation()
  {
    return $this->tuningOperation;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaEngineRecommendationMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaEngineRecommendationMetadata');
