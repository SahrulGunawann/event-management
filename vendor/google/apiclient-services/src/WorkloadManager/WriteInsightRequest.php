<?php


namespace Google\Service\WorkloadManager;

class WriteInsightRequest extends \Google\Model
{
  
  public $agentVersion;
  protected $insightType = Insight::class;
  protected $insightDataType = '';
  
  public $requestId;

  
  public function setAgentVersion($agentVersion)
  {
    $this->agentVersion = $agentVersion;
  }
  
  public function getAgentVersion()
  {
    return $this->agentVersion;
  }
  
  public function setInsight(Insight $insight)
  {
    $this->insight = $insight;
  }
  
  public function getInsight()
  {
    return $this->insight;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(WriteInsightRequest::class, 'Google_Service_WorkloadManager_WriteInsightRequest');
