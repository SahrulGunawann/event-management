<?php


namespace Google\Service\Batch;

class ReportAgentStateRequest extends \Google\Model
{
  protected $agentInfoType = AgentInfo::class;
  protected $agentInfoDataType = '';
  protected $agentTimingInfoType = AgentTimingInfo::class;
  protected $agentTimingInfoDataType = '';
  protected $metadataType = AgentMetadata::class;
  protected $metadataDataType = '';

  
  public function setAgentInfo(AgentInfo $agentInfo)
  {
    $this->agentInfo = $agentInfo;
  }
  
  public function getAgentInfo()
  {
    return $this->agentInfo;
  }
  
  public function setAgentTimingInfo(AgentTimingInfo $agentTimingInfo)
  {
    $this->agentTimingInfo = $agentTimingInfo;
  }
  
  public function getAgentTimingInfo()
  {
    return $this->agentTimingInfo;
  }
  
  public function setMetadata(AgentMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(ReportAgentStateRequest::class, 'Google_Service_Batch_ReportAgentStateRequest');
