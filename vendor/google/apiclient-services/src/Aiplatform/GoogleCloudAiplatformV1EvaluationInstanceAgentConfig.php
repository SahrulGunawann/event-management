<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationInstanceAgentConfig extends \Google\Model
{
  protected $developerInstructionType = GoogleCloudAiplatformV1EvaluationInstanceInstanceData::class;
  protected $developerInstructionDataType = '';
  protected $toolsType = GoogleCloudAiplatformV1EvaluationInstanceAgentConfigTools::class;
  protected $toolsDataType = '';
  
  public $toolsText;

  
  public function setDeveloperInstruction(GoogleCloudAiplatformV1EvaluationInstanceInstanceData $developerInstruction)
  {
    $this->developerInstruction = $developerInstruction;
  }
  
  public function getDeveloperInstruction()
  {
    return $this->developerInstruction;
  }
  
  public function setTools(GoogleCloudAiplatformV1EvaluationInstanceAgentConfigTools $tools)
  {
    $this->tools = $tools;
  }
  
  public function getTools()
  {
    return $this->tools;
  }
  
  public function setToolsText($toolsText)
  {
    $this->toolsText = $toolsText;
  }
  
  public function getToolsText()
  {
    return $this->toolsText;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluationInstanceAgentConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationInstanceAgentConfig');
