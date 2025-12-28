<?php


namespace Google\Service\Dns;

class ManagedZonesListResponse extends \Google\Collection
{
  protected $collection_key = 'managedZones';
  
  public $kind;
  protected $managedZonesType = ManagedZone::class;
  protected $managedZonesDataType = 'array';
  
  public $nextPageToken;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setManagedZones($managedZones)
  {
    $this->managedZones = $managedZones;
  }
  
  public function getManagedZones()
  {
    return $this->managedZones;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ManagedZonesListResponse::class, 'Google_Service_Dns_ManagedZonesListResponse');
