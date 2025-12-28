<?php


namespace Google\Service\FirebaseHosting;

class DnsUpdates extends \Google\Collection
{
  protected $collection_key = 'discovered';
  
  public $checkTime;
  protected $desiredType = DnsRecordSet::class;
  protected $desiredDataType = 'array';
  protected $discoveredType = DnsRecordSet::class;
  protected $discoveredDataType = 'array';

  
  public function setCheckTime($checkTime)
  {
    $this->checkTime = $checkTime;
  }
  
  public function getCheckTime()
  {
    return $this->checkTime;
  }
  
  public function setDesired($desired)
  {
    $this->desired = $desired;
  }
  
  public function getDesired()
  {
    return $this->desired;
  }
  
  public function setDiscovered($discovered)
  {
    $this->discovered = $discovered;
  }
  
  public function getDiscovered()
  {
    return $this->discovered;
  }
}


class_alias(DnsUpdates::class, 'Google_Service_FirebaseHosting_DnsUpdates');
