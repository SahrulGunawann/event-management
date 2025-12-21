<?php


namespace Google\Service\PubsubLite;

class ComputeMessageStatsResponse extends \Google\Model
{
  
  public $messageBytes;
  
  public $messageCount;
  
  public $minimumEventTime;
  
  public $minimumPublishTime;

  
  public function setMessageBytes($messageBytes)
  {
    $this->messageBytes = $messageBytes;
  }
  
  public function getMessageBytes()
  {
    return $this->messageBytes;
  }
  
  public function setMessageCount($messageCount)
  {
    $this->messageCount = $messageCount;
  }
  
  public function getMessageCount()
  {
    return $this->messageCount;
  }
  
  public function setMinimumEventTime($minimumEventTime)
  {
    $this->minimumEventTime = $minimumEventTime;
  }
  
  public function getMinimumEventTime()
  {
    return $this->minimumEventTime;
  }
  
  public function setMinimumPublishTime($minimumPublishTime)
  {
    $this->minimumPublishTime = $minimumPublishTime;
  }
  
  public function getMinimumPublishTime()
  {
    return $this->minimumPublishTime;
  }
}


class_alias(ComputeMessageStatsResponse::class, 'Google_Service_PubsubLite_ComputeMessageStatsResponse');
