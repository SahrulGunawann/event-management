<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ScheduleRunResponse extends \Google\Model
{
  
  public $runResponse;
  
  public $scheduledRunTime;

  
  public function setRunResponse($runResponse)
  {
    $this->runResponse = $runResponse;
  }
  
  public function getRunResponse()
  {
    return $this->runResponse;
  }
  
  public function setScheduledRunTime($scheduledRunTime)
  {
    $this->scheduledRunTime = $scheduledRunTime;
  }
  
  public function getScheduledRunTime()
  {
    return $this->scheduledRunTime;
  }
}


class_alias(GoogleCloudAiplatformV1ScheduleRunResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ScheduleRunResponse');
