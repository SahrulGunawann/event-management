<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1StudySpecMedianAutomatedStoppingSpec extends \Google\Model
{
  
  public $useElapsedDuration;

  
  public function setUseElapsedDuration($useElapsedDuration)
  {
    $this->useElapsedDuration = $useElapsedDuration;
  }
  
  public function getUseElapsedDuration()
  {
    return $this->useElapsedDuration;
  }
}


class_alias(GoogleCloudAiplatformV1StudySpecMedianAutomatedStoppingSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1StudySpecMedianAutomatedStoppingSpec');
