<?php


namespace Google\Service\ServiceNetworking;

class RemoveDnsZoneRequest extends \Google\Model
{
  
  public $consumerNetwork;
  
  public $name;

  
  public function setConsumerNetwork($consumerNetwork)
  {
    $this->consumerNetwork = $consumerNetwork;
  }
  
  public function getConsumerNetwork()
  {
    return $this->consumerNetwork;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(RemoveDnsZoneRequest::class, 'Google_Service_ServiceNetworking_RemoveDnsZoneRequest');
