<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EventActions extends \Google\Model
{
  
  public $artifactDelta;
  
  public $escalate;
  
  public $requestedAuthConfigs;
  
  public $skipSummarization;
  
  public $stateDelta;
  
  public $transferAgent;

  
  public function setArtifactDelta($artifactDelta)
  {
    $this->artifactDelta = $artifactDelta;
  }
  
  public function getArtifactDelta()
  {
    return $this->artifactDelta;
  }
  
  public function setEscalate($escalate)
  {
    $this->escalate = $escalate;
  }
  
  public function getEscalate()
  {
    return $this->escalate;
  }
  
  public function setRequestedAuthConfigs($requestedAuthConfigs)
  {
    $this->requestedAuthConfigs = $requestedAuthConfigs;
  }
  
  public function getRequestedAuthConfigs()
  {
    return $this->requestedAuthConfigs;
  }
  
  public function setSkipSummarization($skipSummarization)
  {
    $this->skipSummarization = $skipSummarization;
  }
  
  public function getSkipSummarization()
  {
    return $this->skipSummarization;
  }
  
  public function setStateDelta($stateDelta)
  {
    $this->stateDelta = $stateDelta;
  }
  
  public function getStateDelta()
  {
    return $this->stateDelta;
  }
  
  public function setTransferAgent($transferAgent)
  {
    $this->transferAgent = $transferAgent;
  }
  
  public function getTransferAgent()
  {
    return $this->transferAgent;
  }
}


class_alias(GoogleCloudAiplatformV1EventActions::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EventActions');
