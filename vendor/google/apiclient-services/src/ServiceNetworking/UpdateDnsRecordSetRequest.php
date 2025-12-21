<?php


namespace Google\Service\ServiceNetworking;

class UpdateDnsRecordSetRequest extends \Google\Model
{
  
  public $consumerNetwork;
  protected $existingDnsRecordSetType = DnsRecordSet::class;
  protected $existingDnsRecordSetDataType = '';
  protected $newDnsRecordSetType = DnsRecordSet::class;
  protected $newDnsRecordSetDataType = '';
  
  public $zone;

  
  public function setConsumerNetwork($consumerNetwork)
  {
    $this->consumerNetwork = $consumerNetwork;
  }
  
  public function getConsumerNetwork()
  {
    return $this->consumerNetwork;
  }
  
  public function setExistingDnsRecordSet(DnsRecordSet $existingDnsRecordSet)
  {
    $this->existingDnsRecordSet = $existingDnsRecordSet;
  }
  
  public function getExistingDnsRecordSet()
  {
    return $this->existingDnsRecordSet;
  }
  
  public function setNewDnsRecordSet(DnsRecordSet $newDnsRecordSet)
  {
    $this->newDnsRecordSet = $newDnsRecordSet;
  }
  
  public function getNewDnsRecordSet()
  {
    return $this->newDnsRecordSet;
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


class_alias(UpdateDnsRecordSetRequest::class, 'Google_Service_ServiceNetworking_UpdateDnsRecordSetRequest');
