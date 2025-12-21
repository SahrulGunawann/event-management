<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1ExportAgentResponse extends \Google\Model
{
  
  public $agentContent;
  
  public $agentUri;
  
  public $commitSha;

  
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
  
  public function setCommitSha($commitSha)
  {
    $this->commitSha = $commitSha;
  }
  
  public function getCommitSha()
  {
    return $this->commitSha;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1ExportAgentResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1ExportAgentResponse');
