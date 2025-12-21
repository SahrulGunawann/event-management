<?php


namespace Google\Service\SQLAdmin;

class DnsNameMapping extends \Google\Model
{
  
  public const CONNECTION_TYPE_CONNECTION_TYPE_UNSPECIFIED = 'CONNECTION_TYPE_UNSPECIFIED';
  
  public const CONNECTION_TYPE_PUBLIC = 'PUBLIC';
  
  public const CONNECTION_TYPE_PRIVATE_SERVICES_ACCESS = 'PRIVATE_SERVICES_ACCESS';
  
  public const CONNECTION_TYPE_PRIVATE_SERVICE_CONNECT = 'PRIVATE_SERVICE_CONNECT';
  
  public const DNS_SCOPE_DNS_SCOPE_UNSPECIFIED = 'DNS_SCOPE_UNSPECIFIED';
  
  public const DNS_SCOPE_INSTANCE = 'INSTANCE';
  
  public $connectionType;
  
  public $dnsScope;
  
  public $name;

  
  public function setConnectionType($connectionType)
  {
    $this->connectionType = $connectionType;
  }
  
  public function getConnectionType()
  {
    return $this->connectionType;
  }
  
  public function setDnsScope($dnsScope)
  {
    $this->dnsScope = $dnsScope;
  }
  
  public function getDnsScope()
  {
    return $this->dnsScope;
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


class_alias(DnsNameMapping::class, 'Google_Service_SQLAdmin_DnsNameMapping');
