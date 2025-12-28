<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ListAgentsResponse extends \Google\Collection
{
  protected $collection_key = 'agents';
  protected $agentsType = GoogleCloudDialogflowCxV3Agent::class;
  protected $agentsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAgents($agents)
  {
    $this->agents = $agents;
  }
  
  public function getAgents()
  {
    return $this->agents;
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


class_alias(GoogleCloudDialogflowCxV3ListAgentsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ListAgentsResponse');
