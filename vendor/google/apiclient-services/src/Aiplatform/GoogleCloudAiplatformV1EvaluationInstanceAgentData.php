<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationInstanceAgentData extends \Google\Model
{
  protected $agentConfigType = GoogleCloudAiplatformV1EvaluationInstanceAgentConfig::class;
  protected $agentConfigDataType = '';
  protected $developerInstructionType = GoogleCloudAiplatformV1EvaluationInstanceInstanceData::class;
  protected $developerInstructionDataType = '';
  protected $eventsType = GoogleCloudAiplatformV1EvaluationInstanceAgentDataEvents::class;
  protected $eventsDataType = '';
  protected $toolsType = GoogleCloudAiplatformV1EvaluationInstanceAgentDataTools::class;
  protected $toolsDataType = '';
  
  public $toolsText;

  
  public function setAgentConfig(GoogleCloudAiplatformV1EvaluationInstanceAgentConfig $agentConfig)
  {
    $this->agentConfig = $agentConfig;
  }
  
  public function getAgentConfig()
  {
    return $this->agentConfig;
  }
  
  public function setDeveloperInstruction(GoogleCloudAiplatformV1EvaluationInstanceInstanceData $developerInstruction)
  {
    $this->developerInstruction = $developerInstruction;
  }
  
  public function getDeveloperInstruction()
  {
    return $this->developerInstruction;
  }
  
  public function setEvents(GoogleCloudAiplatformV1EvaluationInstanceAgentDataEvents $events)
  {
    $this->events = $events;
  }
  
  public function getEvents()
  {
    return $this->events;
  }
  
  public function setTools(GoogleCloudAiplatformV1EvaluationInstanceAgentDataTools $tools)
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


class_alias(GoogleCloudAiplatformV1EvaluationInstanceAgentData::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationInstanceAgentData');
