<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1StudyTimeConstraint extends \Google\Model
{
  
  public $endTime;
  
  public $maxDuration;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setMaxDuration($maxDuration)
  {
    $this->maxDuration = $maxDuration;
  }
  
  public function getMaxDuration()
  {
    return $this->maxDuration;
  }
}


class_alias(GoogleCloudAiplatformV1StudyTimeConstraint::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1StudyTimeConstraint');
