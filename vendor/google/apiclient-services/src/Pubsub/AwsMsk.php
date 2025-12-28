<?php


namespace Google\Service\Pubsub;

class AwsMsk extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_MSK_PERMISSION_DENIED = 'MSK_PERMISSION_DENIED';
  
  public const STATE_PUBLISH_PERMISSION_DENIED = 'PUBLISH_PERMISSION_DENIED';
  
  public const STATE_CLUSTER_NOT_FOUND = 'CLUSTER_NOT_FOUND';
  
  public const STATE_TOPIC_NOT_FOUND = 'TOPIC_NOT_FOUND';
  
  public $awsRoleArn;
  
  public $clusterArn;
  
  public $gcpServiceAccount;
  
  public $state;
  
  public $topic;

  
  public function setAwsRoleArn($awsRoleArn)
  {
    $this->awsRoleArn = $awsRoleArn;
  }
  
  public function getAwsRoleArn()
  {
    return $this->awsRoleArn;
  }
  
  public function setClusterArn($clusterArn)
  {
    $this->clusterArn = $clusterArn;
  }
  
  public function getClusterArn()
  {
    return $this->clusterArn;
  }
  
  public function setGcpServiceAccount($gcpServiceAccount)
  {
    $this->gcpServiceAccount = $gcpServiceAccount;
  }
  
  public function getGcpServiceAccount()
  {
    return $this->gcpServiceAccount;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTopic($topic)
  {
    $this->topic = $topic;
  }
  
  public function getTopic()
  {
    return $this->topic;
  }
}


class_alias(AwsMsk::class, 'Google_Service_Pubsub_AwsMsk');
