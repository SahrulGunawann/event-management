<?php


namespace Google\Service\Dataflow;

class PubsubLocation extends \Google\Model
{
  
  public $dropLateData;
  
  public $dynamicDestinations;
  
  public $idLabel;
  
  public $subscription;
  
  public $timestampLabel;
  
  public $topic;
  
  public $trackingSubscription;
  
  public $withAttributes;

  
  public function setDropLateData($dropLateData)
  {
    $this->dropLateData = $dropLateData;
  }
  
  public function getDropLateData()
  {
    return $this->dropLateData;
  }
  
  public function setDynamicDestinations($dynamicDestinations)
  {
    $this->dynamicDestinations = $dynamicDestinations;
  }
  
  public function getDynamicDestinations()
  {
    return $this->dynamicDestinations;
  }
  
  public function setIdLabel($idLabel)
  {
    $this->idLabel = $idLabel;
  }
  
  public function getIdLabel()
  {
    return $this->idLabel;
  }
  
  public function setSubscription($subscription)
  {
    $this->subscription = $subscription;
  }
  
  public function getSubscription()
  {
    return $this->subscription;
  }
  
  public function setTimestampLabel($timestampLabel)
  {
    $this->timestampLabel = $timestampLabel;
  }
  
  public function getTimestampLabel()
  {
    return $this->timestampLabel;
  }
  
  public function setTopic($topic)
  {
    $this->topic = $topic;
  }
  
  public function getTopic()
  {
    return $this->topic;
  }
  
  public function setTrackingSubscription($trackingSubscription)
  {
    $this->trackingSubscription = $trackingSubscription;
  }
  
  public function getTrackingSubscription()
  {
    return $this->trackingSubscription;
  }
  
  public function setWithAttributes($withAttributes)
  {
    $this->withAttributes = $withAttributes;
  }
  
  public function getWithAttributes()
  {
    return $this->withAttributes;
  }
}


class_alias(PubsubLocation::class, 'Google_Service_Dataflow_PubsubLocation');
