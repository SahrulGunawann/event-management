<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaGenerateAndUpdateAgentFlowResponse extends \Google\Model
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


class_alias(GoogleCloudIntegrationsV1alphaGenerateAndUpdateAgentFlowResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaGenerateAndUpdateAgentFlowResponse');
