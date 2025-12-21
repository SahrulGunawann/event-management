<?php


namespace Google\Service\ServiceNetworking;

class ListDnsZonesResponse extends \Google\Collection
{
  protected $collection_key = 'dnsZonePairs';
  protected $dnsZonePairsType = DnsZonePair::class;
  protected $dnsZonePairsDataType = 'array';

  
  public function setDnsZonePairs($dnsZonePairs)
  {
    $this->dnsZonePairs = $dnsZonePairs;
  }
  
  public function getDnsZonePairs()
  {
    return $this->dnsZonePairs;
  }
}


class_alias(ListDnsZonesResponse::class, 'Google_Service_ServiceNetworking_ListDnsZonesResponse');
