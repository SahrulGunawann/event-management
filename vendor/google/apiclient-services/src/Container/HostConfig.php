<?php


namespace Google\Service\Container;

class HostConfig extends \Google\Collection
{
  protected $collection_key = 'header';
  protected $caType = CertificateConfig::class;
  protected $caDataType = 'array';
  
  public $capabilities;
  protected $clientType = CertificateConfigPair::class;
  protected $clientDataType = 'array';
  
  public $dialTimeout;
  protected $headerType = RegistryHeader::class;
  protected $headerDataType = 'array';
  
  public $host;
  
  public $overridePath;

  
  public function setCa($ca)
  {
    $this->ca = $ca;
  }
  
  public function getCa()
  {
    return $this->ca;
  }
  
  public function setCapabilities($capabilities)
  {
    $this->capabilities = $capabilities;
  }
  
  public function getCapabilities()
  {
    return $this->capabilities;
  }
  
  public function setClient($client)
  {
    $this->client = $client;
  }
  
  public function getClient()
  {
    return $this->client;
  }
  
  public function setDialTimeout($dialTimeout)
  {
    $this->dialTimeout = $dialTimeout;
  }
  
  public function getDialTimeout()
  {
    return $this->dialTimeout;
  }
  
  public function setHeader($header)
  {
    $this->header = $header;
  }
  
  public function getHeader()
  {
    return $this->header;
  }
  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setOverridePath($overridePath)
  {
    $this->overridePath = $overridePath;
  }
  
  public function getOverridePath()
  {
    return $this->overridePath;
  }
}


class_alias(HostConfig::class, 'Google_Service_Container_HostConfig');
