<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1Trial extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_REQUESTED = 'REQUESTED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_COMPLETED = 'COMPLETED';
  
  public const STATE_STOPPING = 'STOPPING';
  protected $collection_key = 'parameters';
  
  public $clientId;
  
  public $endTime;
  protected $finalMeasurementType = GoogleCloudMlV1Measurement::class;
  protected $finalMeasurementDataType = '';
  
  public $infeasibleReason;
  protected $measurementsType = GoogleCloudMlV1Measurement::class;
  protected $measurementsDataType = 'array';
  
  public $name;
  protected $parametersType = GoogleCloudMlV1TrialParameter::class;
  protected $parametersDataType = 'array';
  
  public $startTime;
  
  public $state;
  
  public $trialInfeasible;

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setFinalMeasurement(GoogleCloudMlV1Measurement $finalMeasurement)
  {
    $this->finalMeasurement = $finalMeasurement;
  }
  
  public function getFinalMeasurement()
  {
    return $this->finalMeasurement;
  }
  
  public function setInfeasibleReason($infeasibleReason)
  {
    $this->infeasibleReason = $infeasibleReason;
  }
  
  public function getInfeasibleReason()
  {
    return $this->infeasibleReason;
  }
  
  public function setMeasurements($measurements)
  {
    $this->measurements = $measurements;
  }
  
  public function getMeasurements()
  {
    return $this->measurements;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTrialInfeasible($trialInfeasible)
  {
    $this->trialInfeasible = $trialInfeasible;
  }
  
  public function getTrialInfeasible()
  {
    return $this->trialInfeasible;
  }
}


class_alias(GoogleCloudMlV1Trial::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1Trial');
