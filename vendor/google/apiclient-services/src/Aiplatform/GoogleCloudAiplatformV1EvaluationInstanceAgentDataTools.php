<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationInstanceAgentDataTools extends \Google\Collection
{
  protected $collection_key = 'tool';
  protected $toolType = GoogleCloudAiplatformV1Tool::class;
  protected $toolDataType = 'array';

  
  public function setTool($tool)
  {
    $this->tool = $tool;
  }
  
  public function getTool()
  {
    return $this->tool;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluationInstanceAgentDataTools::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationInstanceAgentDataTools');
