<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TrainingConfig extends \Google\Model
{
  
  public $timeoutTrainingMilliHours;

  
  public function setTimeoutTrainingMilliHours($timeoutTrainingMilliHours)
  {
    $this->timeoutTrainingMilliHours = $timeoutTrainingMilliHours;
  }
  
  public function getTimeoutTrainingMilliHours()
  {
    return $this->timeoutTrainingMilliHours;
  }
}


class_alias(GoogleCloudAiplatformV1TrainingConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TrainingConfig');
