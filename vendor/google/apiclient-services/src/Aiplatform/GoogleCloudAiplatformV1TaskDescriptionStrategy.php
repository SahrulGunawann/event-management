<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TaskDescriptionStrategy extends \Google\Model
{
  
  public $taskDescription;

  
  public function setTaskDescription($taskDescription)
  {
    $this->taskDescription = $taskDescription;
  }
  
  public function getTaskDescription()
  {
    return $this->taskDescription;
  }
}


class_alias(GoogleCloudAiplatformV1TaskDescriptionStrategy::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TaskDescriptionStrategy');
