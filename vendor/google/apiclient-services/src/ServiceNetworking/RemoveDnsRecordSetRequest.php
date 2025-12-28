<?php


namespace Google\Service\ServiceNetworking;

class RemoveDnsRecordSetRequest extends \Google\Model
{
  
  public $consumerNetwork;
  protected $dnsRecordSetType = DnsRecordSet::class;
  protected $dnsRecordSetDataType = '';
  
  public $zone;

  
  public function setConsumerNetwork($consumerNetwork)
  {
    $this->consumerNetwork = $consumerNetwork;
  }
  
  public function getConsumerNetwork()
  {
    return $this->consumerNetwork;
  }
  
  public function setDnsRecordSet(DnsRecordSet $dnsRecordSet)
  {
    $this->dnsRecordSet = $dnsRecordSet;
  }
  
  public function getDnsRecordSet()
  {
    return $this->dnsRecordSet;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(RemoveDnsRecordSetRequest::class, 'Google_Service_ServiceNetworking_RemoveDnsRecordSetRequest');
