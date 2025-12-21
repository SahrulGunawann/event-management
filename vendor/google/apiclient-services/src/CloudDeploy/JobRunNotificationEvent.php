<?php


namespace Google\Service\CloudDeploy;

class JobRunNotificationEvent extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_TYPE_PUBSUB_NOTIFICATION_FAILURE = 'TYPE_PUBSUB_NOTIFICATION_FAILURE';
  
  public const TYPE_TYPE_RESOURCE_STATE_CHANGE = 'TYPE_RESOURCE_STATE_CHANGE';
  
  public const TYPE_TYPE_PROCESS_ABORTED = 'TYPE_PROCESS_ABORTED';
  
  public const TYPE_TYPE_RESTRICTION_VIOLATED = 'TYPE_RESTRICTION_VIOLATED';
  
  public const TYPE_TYPE_RESOURCE_DELETED = 'TYPE_RESOURCE_DELETED';
  
  public const TYPE_TYPE_ROLLOUT_UPDATE = 'TYPE_ROLLOUT_UPDATE';
  
  public const TYPE_TYPE_DEPLOY_POLICY_EVALUATION = 'TYPE_DEPLOY_POLICY_EVALUATION';
  
  public const TYPE_TYPE_RENDER_STATUES_CHANGE = 'TYPE_RENDER_STATUES_CHANGE';
  
  public $jobRun;
  
  public $message;
  
  public $pipelineUid;
  
  public $release;
  
  public $releaseUid;
  
  public $rollout;
  
  public $rolloutUid;
  
  public $targetId;
  
  public $type;

  
  public function setJobRun($jobRun)
  {
    $this->jobRun = $jobRun;
  }
  
  public function getJobRun()
  {
    return $this->jobRun;
  }
  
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
  
  public function setReleaseUid($releaseUid)
  {
    $this->releaseUid = $releaseUid;
  }
  
  public function getReleaseUid()
  {
    return $this->releaseUid;
  }
  
  public function setRollout($rollout)
  {
    $this->rollout = $rollout;
  }
  
  public function getRollout()
  {
    return $this->rollout;
  }
  
  public function setRolloutUid($rolloutUid)
  {
    $this->rolloutUid = $rolloutUid;
  }
  
  public function getRolloutUid()
  {
    return $this->rolloutUid;
  }
  
  public function setTargetId($targetId)
  {
    $this->targetId = $targetId;
  }
  
  public function getTargetId()
  {
    return $this->targetId;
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


class_alias(JobRunNotificationEvent::class, 'Google_Service_CloudDeploy_JobRunNotificationEvent');
