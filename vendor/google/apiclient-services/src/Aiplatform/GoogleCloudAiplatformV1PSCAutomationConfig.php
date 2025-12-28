<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PSCAutomationConfig extends \Google\Model
{
  
  public const STATE_PSC_AUTOMATION_STATE_UNSPECIFIED = 'PSC_AUTOMATION_STATE_UNSPECIFIED';
  
  public const STATE_PSC_AUTOMATION_STATE_SUCCESSFUL = 'PSC_AUTOMATION_STATE_SUCCESSFUL';
  
  public const STATE_PSC_AUTOMATION_STATE_FAILED = 'PSC_AUTOMATION_STATE_FAILED';
  
  public $errorMessage;
  
  public $forwardingRule;
  
  public $ipAddress;
  
  public $network;
  
  public $projectId;
  
  public $state;

  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setForwardingRule($forwardingRule)
  {
    $this->forwardingRule = $forwardingRule;
  }
  
  public function getForwardingRule()
  {
    return $this->forwardingRule;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudAiplatformV1PSCAutomationConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PSCAutomationConfig');
