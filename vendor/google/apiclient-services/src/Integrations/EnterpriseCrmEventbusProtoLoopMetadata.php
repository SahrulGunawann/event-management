<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoLoopMetadata extends \Google\Model
{
  
  public const FAILURE_LOCATION_UNKNOWN = 'UNKNOWN';
  
  public const FAILURE_LOCATION_SUBWORKFLOW = 'SUBWORKFLOW';
  
  public const FAILURE_LOCATION_PARAM_OVERRIDING = 'PARAM_OVERRIDING';
  
  public const FAILURE_LOCATION_PARAM_AGGREGATING = 'PARAM_AGGREGATING';
  
  public const FAILURE_LOCATION_SETTING_ITERATION_ELEMENT = 'SETTING_ITERATION_ELEMENT';
  
  public const FAILURE_LOCATION_GETTING_LIST_TO_ITERATE = 'GETTING_LIST_TO_ITERATE';
  
  public const FAILURE_LOCATION_CONDITION_EVALUATION = 'CONDITION_EVALUATION';
  
  public const FAILURE_LOCATION_BUILDING_REQUEST = 'BUILDING_REQUEST';
  
  public $currentIterationCount;
  
  public $currentIterationDetail;
  
  public $errorMsg;
  
  public $failureLocation;

  
  public function setCurrentIterationCount($currentIterationCount)
  {
    $this->currentIterationCount = $currentIterationCount;
  }
  
  public function getCurrentIterationCount()
  {
    return $this->currentIterationCount;
  }
  
  public function setCurrentIterationDetail($currentIterationDetail)
  {
    $this->currentIterationDetail = $currentIterationDetail;
  }
  
  public function getCurrentIterationDetail()
  {
    return $this->currentIterationDetail;
  }
  
  public function setErrorMsg($errorMsg)
  {
    $this->errorMsg = $errorMsg;
  }
  
  public function getErrorMsg()
  {
    return $this->errorMsg;
  }
  
  public function setFailureLocation($failureLocation)
  {
    $this->failureLocation = $failureLocation;
  }
  
  public function getFailureLocation()
  {
    return $this->failureLocation;
  }
}


class_alias(EnterpriseCrmEventbusProtoLoopMetadata::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoLoopMetadata');
