<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1ExportAgentResponse extends \Google\Model
{
  
  public $agentContent;
  
  public $agentUri;

  
  public function setAgentContent($agentContent)
  {
    $this->agentContent = $agentContent;
  }
  
  public function getAgentContent()
  {
    return $this->agentContent;
  }
  
  public function setAgentUri($agentUri)
  {
    $this->agentUri = $agentUri;
  }
  
  public function getAgentUri()
  {
    return $this->agentUri;
  }
}


class_alias(GoogleCloudDialogflowV2beta1ExportAgentResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1ExportAgentResponse');
