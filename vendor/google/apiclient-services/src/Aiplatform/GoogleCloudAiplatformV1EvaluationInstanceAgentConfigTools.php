<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationInstanceAgentConfigTools extends \Google\Collection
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


class_alias(GoogleCloudAiplatformV1EvaluationInstanceAgentConfigTools::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationInstanceAgentConfigTools');
