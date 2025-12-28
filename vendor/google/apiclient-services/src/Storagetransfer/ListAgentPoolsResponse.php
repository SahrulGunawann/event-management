<?php


namespace Google\Service\Storagetransfer;

class ListAgentPoolsResponse extends \Google\Collection
{
  protected $collection_key = 'agentPools';
  protected $agentPoolsType = AgentPool::class;
  protected $agentPoolsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAgentPools($agentPools)
  {
    $this->agentPools = $agentPools;
  }
  
  public function getAgentPools()
  {
    return $this->agentPools;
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


class_alias(ListAgentPoolsResponse::class, 'Google_Service_Storagetransfer_ListAgentPoolsResponse');
