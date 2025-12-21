<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaListAgentFlowsResponse extends \Google\Collection
{
  protected $collection_key = 'agentFlows';
  protected $agentFlowsType = GoogleCloudIntegrationsV1alphaAgentFlow::class;
  protected $agentFlowsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAgentFlows($agentFlows)
  {
    $this->agentFlows = $agentFlows;
  }
  
  public function getAgentFlows()
  {
    return $this->agentFlows;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaListAgentFlowsResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaListAgentFlowsResponse');
