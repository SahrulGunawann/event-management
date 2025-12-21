<?php


namespace Google\Service\ServiceNetworking;

class AddDnsZoneResponse extends \Google\Model
{
  protected $consumerPeeringZoneType = DnsZone::class;
  protected $consumerPeeringZoneDataType = '';
  protected $producerPrivateZoneType = DnsZone::class;
  protected $producerPrivateZoneDataType = '';

  
  public function setConsumerPeeringZone(DnsZone $consumerPeeringZone)
  {
    $this->consumerPeeringZone = $consumerPeeringZone;
  }
  
  public function getConsumerPeeringZone()
  {
    return $this->consumerPeeringZone;
  }
  
  public function setProducerPrivateZone(DnsZone $producerPrivateZone)
  {
    $this->producerPrivateZone = $producerPrivateZone;
  }
  
  public function getProducerPrivateZone()
  {
    return $this->producerPrivateZone;
  }
}


class_alias(AddDnsZoneResponse::class, 'Google_Service_ServiceNetworking_AddDnsZoneResponse');
