<?php


namespace Google\Service\Dataflow;

class PubSubIODetails extends \Google\Model
{
  
  public $subscription;
  
  public $topic;

  
  public function setSubscription($subscription)
  {
    $this->subscription = $subscription;
  }
  
  public function getSubscription()
  {
    return $this->subscription;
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


class_alias(PubSubIODetails::class, 'Google_Service_Dataflow_PubSubIODetails');
