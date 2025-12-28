<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaReplayExecutionResponse extends \Google\Model
{
  
  public $executionId;
  
  public $outputParameters;
  
  public $replayedExecutionId;

  
  public function setExecutionId($executionId)
  {
    $this->executionId = $executionId;
  }
  
  public function getExecutionId()
  {
    return $this->executionId;
  }
  
  public function setOutputParameters($outputParameters)
  {
    $this->outputParameters = $outputParameters;
  }
  
  public function getOutputParameters()
  {
    return $this->outputParameters;
  }
  
  public function setReplayedExecutionId($replayedExecutionId)
  {
    $this->replayedExecutionId = $replayedExecutionId;
  }
  
  public function getReplayedExecutionId()
  {
    return $this->replayedExecutionId;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaReplayExecutionResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaReplayExecutionResponse');
