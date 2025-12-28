<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaGenerateAgentFlowResponse extends \Google\Model
{
  protected $agentFlowType = GoogleCloudIntegrationsV1alphaAgentFlow::class;
  protected $agentFlowDataType = '';

  
  public function setAgentFlow(GoogleCloudIntegrationsV1alphaAgentFlow $agentFlow)
  {
    $this->agentFlow = $agentFlow;
  }
  
  public function getAgentFlow()
  {
    return $this->agentFlow;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaGenerateAgentFlowResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaGenerateAgentFlowResponse');
