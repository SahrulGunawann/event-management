<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CheckTrialEarlyStoppingStateResponse extends \Google\Model
{
  
  public $shouldStop;

  
  public function setShouldStop($shouldStop)
  {
    $this->shouldStop = $shouldStop;
  }
  
  public function getShouldStop()
  {
    return $this->shouldStop;
  }
}


class_alias(GoogleCloudAiplatformV1CheckTrialEarlyStoppingStateResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CheckTrialEarlyStoppingStateResponse');
