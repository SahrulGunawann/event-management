<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TrajectorySingleToolUseSpec extends \Google\Model
{
  
  public $toolName;

  
  public function setToolName($toolName)
  {
    $this->toolName = $toolName;
  }
  
  public function getToolName()
  {
    return $this->toolName;
  }
}


class_alias(GoogleCloudAiplatformV1TrajectorySingleToolUseSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TrajectorySingleToolUseSpec');
