<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ToolAuthenticationServiceAgentAuthConfig extends \Google\Model
{
  
  public const SERVICE_AGENT_AUTH_SERVICE_AGENT_AUTH_UNSPECIFIED = 'SERVICE_AGENT_AUTH_UNSPECIFIED';
  
  public const SERVICE_AGENT_AUTH_ID_TOKEN = 'ID_TOKEN';
  
  public const SERVICE_AGENT_AUTH_ACCESS_TOKEN = 'ACCESS_TOKEN';
  
  public $serviceAgentAuth;

  
  public function setServiceAgentAuth($serviceAgentAuth)
  {
    $this->serviceAgentAuth = $serviceAgentAuth;
  }
  
  public function getServiceAgentAuth()
  {
    return $this->serviceAgentAuth;
  }
}


class_alias(GoogleCloudDialogflowCxV3ToolAuthenticationServiceAgentAuthConfig::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ToolAuthenticationServiceAgentAuthConfig');
