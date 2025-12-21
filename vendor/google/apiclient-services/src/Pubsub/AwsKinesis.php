<?php


namespace Google\Service\Pubsub;

class AwsKinesis extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_KINESIS_PERMISSION_DENIED = 'KINESIS_PERMISSION_DENIED';
  
  public const STATE_PUBLISH_PERMISSION_DENIED = 'PUBLISH_PERMISSION_DENIED';
  
  public const STATE_STREAM_NOT_FOUND = 'STREAM_NOT_FOUND';
  
  public const STATE_CONSUMER_NOT_FOUND = 'CONSUMER_NOT_FOUND';
  
  public $awsRoleArn;
  
  public $consumerArn;
  
  public $gcpServiceAccount;
  
  public $state;
  
  public $streamArn;

  
  public function setAwsRoleArn($awsRoleArn)
  {
    $this->awsRoleArn = $awsRoleArn;
  }
  
  public function getAwsRoleArn()
  {
    return $this->awsRoleArn;
  }
  
  public function setConsumerArn($consumerArn)
  {
    $this->consumerArn = $consumerArn;
  }
  
  public function getConsumerArn()
  {
    return $this->consumerArn;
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
  
  public function setStreamArn($streamArn)
  {
    $this->streamArn = $streamArn;
  }
  
  public function getStreamArn()
  {
    return $this->streamArn;
  }
}


class_alias(AwsKinesis::class, 'Google_Service_Pubsub_AwsKinesis');
