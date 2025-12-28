<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Trial extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_REQUESTED = 'REQUESTED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_STOPPING = 'STOPPING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_INFEASIBLE = 'INFEASIBLE';
  protected $collection_key = 'parameters';
  
  public $clientId;
  
  public $customJob;
  
  public $endTime;
  protected $finalMeasurementType = GoogleCloudAiplatformV1Measurement::class;
  protected $finalMeasurementDataType = '';
  
  public $id;
  
  public $infeasibleReason;
  protected $measurementsType = GoogleCloudAiplatformV1Measurement::class;
  protected $measurementsDataType = 'array';
  
  public $name;
  protected $parametersType = GoogleCloudAiplatformV1TrialParameter::class;
  protected $parametersDataType = 'array';
  
  public $startTime;
  
  public $state;
  
  public $webAccessUris;

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setCustomJob($customJob)
  {
    $this->customJob = $customJob;
  }
  
  public function getCustomJob()
  {
    return $this->customJob;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setFinalMeasurement(GoogleCloudAiplatformV1Measurement $finalMeasurement)
  {
    $this->finalMeasurement = $finalMeasurement;
  }
  
  public function getFinalMeasurement()
  {
    return $this->finalMeasurement;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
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
  
  public function setWebAccessUris($webAccessUris)
  {
    $this->webAccessUris = $webAccessUris;
  }
  
  public function getWebAccessUris()
  {
    return $this->webAccessUris;
  }
}


class_alias(GoogleCloudAiplatformV1Trial::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Trial');
