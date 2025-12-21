<?php


namespace Google\Service\Dns;

class DnsKeysListResponse extends \Google\Collection
{
  protected $collection_key = 'dnsKeys';
  protected $dnsKeysType = DnsKey::class;
  protected $dnsKeysDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setDnsKeys($dnsKeys)
  {
    $this->dnsKeys = $dnsKeys;
  }
  
  public function getDnsKeys()
  {
    return $this->dnsKeys;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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


class_alias(DnsKeysListResponse::class, 'Google_Service_Dns_DnsKeysListResponse');
