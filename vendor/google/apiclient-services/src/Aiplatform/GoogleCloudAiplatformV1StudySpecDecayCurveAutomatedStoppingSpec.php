<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1StudySpecDecayCurveAutomatedStoppingSpec extends \Google\Model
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


class_alias(GoogleCloudAiplatformV1StudySpecDecayCurveAutomatedStoppingSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1StudySpecDecayCurveAutomatedStoppingSpec');
