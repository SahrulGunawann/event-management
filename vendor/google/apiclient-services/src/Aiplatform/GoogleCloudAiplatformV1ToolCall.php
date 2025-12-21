<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ToolCall extends \Google\Model
{
  
  public $toolInput;
  
  public $toolName;

  
  public function setToolInput($toolInput)
  {
    $this->toolInput = $toolInput;
  }
  
  public function getToolInput()
  {
    return $this->toolInput;
  }
  
  public function setToolName($toolName)
  {
    $this->toolName = $toolName;
  }
  
  public function getToolName()
  {
    return $this->toolName;
  }
}


class_alias(GoogleCloudAiplatformV1ToolCall::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ToolCall');
