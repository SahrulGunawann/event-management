<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Trajectory extends \Google\Collection
{
  protected $collection_key = 'toolCalls';
  protected $toolCallsType = GoogleCloudAiplatformV1ToolCall::class;
  protected $toolCallsDataType = 'array';

  
  public function setToolCalls($toolCalls)
  {
    $this->toolCalls = $toolCalls;
  }
  
  public function getToolCalls()
  {
    return $this->toolCalls;
  }
}


class_alias(GoogleCloudAiplatformV1Trajectory::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Trajectory');
