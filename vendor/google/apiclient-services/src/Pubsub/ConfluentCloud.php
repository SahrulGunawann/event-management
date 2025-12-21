<?php


namespace Google\Service\Pubsub;

class ConfluentCloud extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CONFLUENT_CLOUD_PERMISSION_DENIED = 'CONFLUENT_CLOUD_PERMISSION_DENIED';
  
  public const STATE_PUBLISH_PERMISSION_DENIED = 'PUBLISH_PERMISSION_DENIED';
  
  public const STATE_UNREACHABLE_BOOTSTRAP_SERVER = 'UNREACHABLE_BOOTSTRAP_SERVER';
  
  public const STATE_CLUSTER_NOT_FOUND = 'CLUSTER_NOT_FOUND';
  
  public const STATE_TOPIC_NOT_FOUND = 'TOPIC_NOT_FOUND';
  
  public $bootstrapServer;
  
  public $clusterId;
  
  public $gcpServiceAccount;
  
  public $identityPoolId;
  
  public $state;
  
  public $topic;

  
  public function setBootstrapServer($bootstrapServer)
  {
    $this->bootstrapServer = $bootstrapServer;
  }
  
  public function getBootstrapServer()
  {
    return $this->bootstrapServer;
  }
  
  public function setClusterId($clusterId)
  {
    $this->clusterId = $clusterId;
  }
  
  public function getClusterId()
  {
    return $this->clusterId;
  }
  
  public function setGcpServiceAccount($gcpServiceAccount)
  {
    $this->gcpServiceAccount = $gcpServiceAccount;
  }
  
  public function getGcpServiceAccount()
  {
    return $this->gcpServiceAccount;
  }
  
  public function setIdentityPoolId($identityPoolId)
  {
    $this->identityPoolId = $identityPoolId;
  }
  
  public function getIdentityPoolId()
  {
    return $this->identityPoolId;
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


class_alias(ConfluentCloud::class, 'Google_Service_Pubsub_ConfluentCloud');
