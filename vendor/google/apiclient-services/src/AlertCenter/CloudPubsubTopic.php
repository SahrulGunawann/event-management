<?php


namespace Google\Service\AlertCenter;

class CloudPubsubTopic extends \Google\Model
{
  
  public const PAYLOAD_FORMAT_PAYLOAD_FORMAT_UNSPECIFIED = 'PAYLOAD_FORMAT_UNSPECIFIED';
  
  public const PAYLOAD_FORMAT_JSON = 'JSON';
  
  public $payloadFormat;
  
  public $topicName;

  
  public function setPayloadFormat($payloadFormat)
  {
    $this->payloadFormat = $payloadFormat;
  }
  
  public function getPayloadFormat()
  {
    return $this->payloadFormat;
  }
  
  public function setTopicName($topicName)
  {
    $this->topicName = $topicName;
  }
  
  public function getTopicName()
  {
    return $this->topicName;
  }
}


class_alias(CloudPubsubTopic::class, 'Google_Service_AlertCenter_CloudPubsubTopic');
