<?php


namespace Google\Service\CloudDeploy;

class TargetRender extends \Google\Model
{
  
  public const FAILURE_CAUSE_FAILURE_CAUSE_UNSPECIFIED = 'FAILURE_CAUSE_UNSPECIFIED';
  
  public const FAILURE_CAUSE_CLOUD_BUILD_UNAVAILABLE = 'CLOUD_BUILD_UNAVAILABLE';
  
  public const FAILURE_CAUSE_EXECUTION_FAILED = 'EXECUTION_FAILED';
  
  public const FAILURE_CAUSE_CLOUD_BUILD_REQUEST_FAILED = 'CLOUD_BUILD_REQUEST_FAILED';
  
  public const FAILURE_CAUSE_VERIFICATION_CONFIG_NOT_FOUND = 'VERIFICATION_CONFIG_NOT_FOUND';
  
  public const FAILURE_CAUSE_CUSTOM_ACTION_NOT_FOUND = 'CUSTOM_ACTION_NOT_FOUND';
  
  public const FAILURE_CAUSE_DEPLOYMENT_STRATEGY_NOT_SUPPORTED = 'DEPLOYMENT_STRATEGY_NOT_SUPPORTED';
  
  public const FAILURE_CAUSE_RENDER_FEATURE_NOT_SUPPORTED = 'RENDER_FEATURE_NOT_SUPPORTED';
  
  public const RENDERING_STATE_TARGET_RENDER_STATE_UNSPECIFIED = 'TARGET_RENDER_STATE_UNSPECIFIED';
  
  public const RENDERING_STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const RENDERING_STATE_FAILED = 'FAILED';
  
  public const RENDERING_STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public $failureCause;
  
  public $failureMessage;
  protected $metadataType = RenderMetadata::class;
  protected $metadataDataType = '';
  
  public $renderingBuild;
  
  public $renderingState;

  
  public function setFailureCause($failureCause)
  {
    $this->failureCause = $failureCause;
  }
  
  public function getFailureCause()
  {
    return $this->failureCause;
  }
  
  public function setFailureMessage($failureMessage)
  {
    $this->failureMessage = $failureMessage;
  }
  
  public function getFailureMessage()
  {
    return $this->failureMessage;
  }
  
  public function setMetadata(RenderMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setRenderingBuild($renderingBuild)
  {
    $this->renderingBuild = $renderingBuild;
  }
  
  public function getRenderingBuild()
  {
    return $this->renderingBuild;
  }
  
  public function setRenderingState($renderingState)
  {
    $this->renderingState = $renderingState;
  }
  
  public function getRenderingState()
  {
    return $this->renderingState;
  }
}


class_alias(TargetRender::class, 'Google_Service_CloudDeploy_TargetRender');
