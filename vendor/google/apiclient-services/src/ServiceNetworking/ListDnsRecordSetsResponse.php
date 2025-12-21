<?php


namespace Google\Service\ServiceNetworking;

class ListDnsRecordSetsResponse extends \Google\Collection
{
  protected $collection_key = 'dnsRecordSets';
  protected $dnsRecordSetsType = DnsRecordSet::class;
  protected $dnsRecordSetsDataType = 'array';

  
  public function setDnsRecordSets($dnsRecordSets)
  {
    $this->dnsRecordSets = $dnsRecordSets;
  }
  
  public function getDnsRecordSets()
  {
    return $this->dnsRecordSets;
  }
}


class_alias(ListDnsRecordSetsResponse::class, 'Google_Service_ServiceNetworking_ListDnsRecordSetsResponse');
