<?php


namespace Google\Service\ServiceNetworking;

class AddDnsZoneRequest extends \Google\Model
{
  
  public $consumerNetwork;
  
  public $dnsSuffix;
  
  public $name;

  
  public function setConsumerNetwork($consumerNetwork)
  {
    $this->consumerNetwork = $consumerNetwork;
  }
  
  public function getConsumerNetwork()
  {
    return $this->consumerNetwork;
  }
  
  public function setDnsSuffix($dnsSuffix)
  {
    $this->dnsSuffix = $dnsSuffix;
  }
  
  public function getDnsSuffix()
  {
    return $this->dnsSuffix;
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


class_alias(AddDnsZoneRequest::class, 'Google_Service_ServiceNetworking_AddDnsZoneRequest');
