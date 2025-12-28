<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListDnsZonesResponse extends \Google\Collection
{
  protected $collection_key = 'dnsZones';
  protected $dnsZonesType = GoogleCloudApigeeV1DnsZone::class;
  protected $dnsZonesDataType = 'array';
  
  public $nextPageToken;

  
  public function setDnsZones($dnsZones)
  {
    $this->dnsZones = $dnsZones;
  }
  
  public function getDnsZones()
  {
    return $this->dnsZones;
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


class_alias(GoogleCloudApigeeV1ListDnsZonesResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListDnsZonesResponse');
