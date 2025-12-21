<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NasTrial extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_REQUESTED = 'REQUESTED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_STOPPING = 'STOPPING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_INFEASIBLE = 'INFEASIBLE';
  
  public $endTime;
  protected $finalMeasurementType = GoogleCloudAiplatformV1Measurement::class;
  protected $finalMeasurementDataType = '';
  
  public $id;
  
  public $startTime;
  
  public $state;

  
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
}


class_alias(GoogleCloudAiplatformV1NasTrial::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NasTrial');
