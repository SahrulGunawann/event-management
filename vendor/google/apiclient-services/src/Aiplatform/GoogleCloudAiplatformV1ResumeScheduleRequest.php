<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ResumeScheduleRequest extends \Google\Model
{
  
  public $catchUp;

  
  public function setCatchUp($catchUp)
  {
    $this->catchUp = $catchUp;
  }
  
  public function getCatchUp()
  {
    return $this->catchUp;
  }
}


class_alias(GoogleCloudAiplatformV1ResumeScheduleRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ResumeScheduleRequest');
