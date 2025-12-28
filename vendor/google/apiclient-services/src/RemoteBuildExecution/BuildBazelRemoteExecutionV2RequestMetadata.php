<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2RequestMetadata extends \Google\Model
{
  public $actionId;
  public $actionMnemonic;
  public $configurationId;
  public $correlatedInvocationsId;
  public $targetId;
  protected $toolDetailsType = BuildBazelRemoteExecutionV2ToolDetails::class;
  protected $toolDetailsDataType = '';
  public $toolInvocationId;

  public function setActionId($actionId)
  {
    $this->actionId = $actionId;
  }
  public function getActionId()
  {
    return $this->actionId;
  }
  public function setActionMnemonic($actionMnemonic)
  {
    $this->actionMnemonic = $actionMnemonic;
  }
  public function getActionMnemonic()
  {
    return $this->actionMnemonic;
  }
  public function setConfigurationId($configurationId)
  {
    $this->configurationId = $configurationId;
  }
  public function getConfigurationId()
  {
    return $this->configurationId;
  }
  public function setCorrelatedInvocationsId($correlatedInvocationsId)
  {
    $this->correlatedInvocationsId = $correlatedInvocationsId;
  }
  public function getCorrelatedInvocationsId()
  {
    return $this->correlatedInvocationsId;
  }
  public function setTargetId($targetId)
  {
    $this->targetId = $targetId;
  }
  public function getTargetId()
  {
    return $this->targetId;
  }
  
  public function setToolDetails(BuildBazelRemoteExecutionV2ToolDetails $toolDetails)
  {
    $this->toolDetails = $toolDetails;
  }
  
  public function getToolDetails()
  {
    return $this->toolDetails;
  }
  public function setToolInvocationId($toolInvocationId)
  {
    $this->toolInvocationId = $toolInvocationId;
  }
  public function getToolInvocationId()
  {
    return $this->toolInvocationId;
  }
}


class_alias(BuildBazelRemoteExecutionV2RequestMetadata::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2RequestMetadata');
