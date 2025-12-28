<?php


namespace Google\Service\CloudDeploy;

class ReleaseRenderEvent extends \Google\Model
{
  
  public const RELEASE_RENDER_STATE_RENDER_STATE_UNSPECIFIED = 'RENDER_STATE_UNSPECIFIED';
  
  public const RELEASE_RENDER_STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const RELEASE_RENDER_STATE_FAILED = 'FAILED';
  
  public const RELEASE_RENDER_STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_TYPE_PUBSUB_NOTIFICATION_FAILURE = 'TYPE_PUBSUB_NOTIFICATION_FAILURE';
  
  public const TYPE_TYPE_RESOURCE_STATE_CHANGE = 'TYPE_RESOURCE_STATE_CHANGE';
  
  public const TYPE_TYPE_PROCESS_ABORTED = 'TYPE_PROCESS_ABORTED';
  
  public const TYPE_TYPE_RESTRICTION_VIOLATED = 'TYPE_RESTRICTION_VIOLATED';
  
  public const TYPE_TYPE_RESOURCE_DELETED = 'TYPE_RESOURCE_DELETED';
  
  public const TYPE_TYPE_ROLLOUT_UPDATE = 'TYPE_ROLLOUT_UPDATE';
  
  public const TYPE_TYPE_DEPLOY_POLICY_EVALUATION = 'TYPE_DEPLOY_POLICY_EVALUATION';
  
  public const TYPE_TYPE_RENDER_STATUES_CHANGE = 'TYPE_RENDER_STATUES_CHANGE';
  
  public $message;
  
  public $pipelineUid;
  
  public $release;
  
  public $releaseRenderState;
  
  public $type;

  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setPipelineUid($pipelineUid)
  {
    $this->pipelineUid = $pipelineUid;
  }
  
  public function getPipelineUid()
  {
    return $this->pipelineUid;
  }
  
  public function setRelease($release)
  {
    $this->release = $release;
  }
  
  public function getRelease()
  {
    return $this->release;
  }
  
  public function setReleaseRenderState($releaseRenderState)
  {
    $this->releaseRenderState = $releaseRenderState;
  }
  
  public function getReleaseRenderState()
  {
    return $this->releaseRenderState;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ReleaseRenderEvent::class, 'Google_Service_CloudDeploy_ReleaseRenderEvent');
