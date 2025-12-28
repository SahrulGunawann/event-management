<?php


namespace Google\Service\AnalyticsHub;

class DeadLetterPolicy extends \Google\Model
{
  
  public $deadLetterTopic;
  
  public $maxDeliveryAttempts;

  
  public function setDeadLetterTopic($deadLetterTopic)
  {
    $this->deadLetterTopic = $deadLetterTopic;
  }
  
  public function getDeadLetterTopic()
  {
    return $this->deadLetterTopic;
  }
  
  public function setMaxDeliveryAttempts($maxDeliveryAttempts)
  {
    $this->maxDeliveryAttempts = $maxDeliveryAttempts;
  }
  
  public function getMaxDeliveryAttempts()
  {
    return $this->maxDeliveryAttempts;
  }
}


class_alias(DeadLetterPolicy::class, 'Google_Service_AnalyticsHub_DeadLetterPolicy');
