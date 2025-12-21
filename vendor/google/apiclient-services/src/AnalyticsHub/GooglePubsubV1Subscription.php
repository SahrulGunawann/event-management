<?php


namespace Google\Service\AnalyticsHub;

class GooglePubsubV1Subscription extends \Google\Collection
{
  protected $collection_key = 'messageTransforms';
  
  public $ackDeadlineSeconds;
  protected $bigqueryConfigType = BigQueryConfig::class;
  protected $bigqueryConfigDataType = '';
  protected $cloudStorageConfigType = CloudStorageConfig::class;
  protected $cloudStorageConfigDataType = '';
  protected $deadLetterPolicyType = DeadLetterPolicy::class;
  protected $deadLetterPolicyDataType = '';
  
  public $detached;
  
  public $enableExactlyOnceDelivery;
  
  public $enableMessageOrdering;
  protected $expirationPolicyType = ExpirationPolicy::class;
  protected $expirationPolicyDataType = '';
  
  public $filter;
  
  public $labels;
  
  public $messageRetentionDuration;
  protected $messageTransformsType = MessageTransform::class;
  protected $messageTransformsDataType = 'array';
  
  public $name;
  protected $pushConfigType = PushConfig::class;
  protected $pushConfigDataType = '';
  
  public $retainAckedMessages;
  protected $retryPolicyType = RetryPolicy::class;
  protected $retryPolicyDataType = '';
  
  public $tags;

  
  public function setAckDeadlineSeconds($ackDeadlineSeconds)
  {
    $this->ackDeadlineSeconds = $ackDeadlineSeconds;
  }
  
  public function getAckDeadlineSeconds()
  {
    return $this->ackDeadlineSeconds;
  }
  
  public function setBigqueryConfig(BigQueryConfig $bigqueryConfig)
  {
    $this->bigqueryConfig = $bigqueryConfig;
  }
  
  public function getBigqueryConfig()
  {
    return $this->bigqueryConfig;
  }
  
  public function setCloudStorageConfig(CloudStorageConfig $cloudStorageConfig)
  {
    $this->cloudStorageConfig = $cloudStorageConfig;
  }
  
  public function getCloudStorageConfig()
  {
    return $this->cloudStorageConfig;
  }
  
  public function setDeadLetterPolicy(DeadLetterPolicy $deadLetterPolicy)
  {
    $this->deadLetterPolicy = $deadLetterPolicy;
  }
  
  public function getDeadLetterPolicy()
  {
    return $this->deadLetterPolicy;
  }
  
  public function setDetached($detached)
  {
    $this->detached = $detached;
  }
  
  public function getDetached()
  {
    return $this->detached;
  }
  
  public function setEnableExactlyOnceDelivery($enableExactlyOnceDelivery)
  {
    $this->enableExactlyOnceDelivery = $enableExactlyOnceDelivery;
  }
  
  public function getEnableExactlyOnceDelivery()
  {
    return $this->enableExactlyOnceDelivery;
  }
  
  public function setEnableMessageOrdering($enableMessageOrdering)
  {
    $this->enableMessageOrdering = $enableMessageOrdering;
  }
  
  public function getEnableMessageOrdering()
  {
    return $this->enableMessageOrdering;
  }
  
  public function setExpirationPolicy(ExpirationPolicy $expirationPolicy)
  {
    $this->expirationPolicy = $expirationPolicy;
  }
  
  public function getExpirationPolicy()
  {
    return $this->expirationPolicy;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMessageRetentionDuration($messageRetentionDuration)
  {
    $this->messageRetentionDuration = $messageRetentionDuration;
  }
  
  public function getMessageRetentionDuration()
  {
    return $this->messageRetentionDuration;
  }
  
  public function setMessageTransforms($messageTransforms)
  {
    $this->messageTransforms = $messageTransforms;
  }
  
  public function getMessageTransforms()
  {
    return $this->messageTransforms;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPushConfig(PushConfig $pushConfig)
  {
    $this->pushConfig = $pushConfig;
  }
  
  public function getPushConfig()
  {
    return $this->pushConfig;
  }
  
  public function setRetainAckedMessages($retainAckedMessages)
  {
    $this->retainAckedMessages = $retainAckedMessages;
  }
  
  public function getRetainAckedMessages()
  {
    return $this->retainAckedMessages;
  }
  
  public function setRetryPolicy(RetryPolicy $retryPolicy)
  {
    $this->retryPolicy = $retryPolicy;
  }
  
  public function getRetryPolicy()
  {
    return $this->retryPolicy;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(GooglePubsubV1Subscription::class, 'Google_Service_AnalyticsHub_GooglePubsubV1Subscription');
