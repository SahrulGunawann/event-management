<?php


namespace Google\Service\AndroidManagement;

class ProxyInfo extends \Google\Collection
{
  protected $collection_key = 'excludedHosts';
  
  public $excludedHosts;
  
  public $host;
  
  public $pacUri;
  
  public $port;

  
  public function setExcludedHosts($excludedHosts)
  {
    $this->excludedHosts = $excludedHosts;
  }
  
  public function getExcludedHosts()
  {
    return $this->excludedHosts;
  }
  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setPacUri($pacUri)
  {
    $this->pacUri = $pacUri;
  }
  
  public function getPacUri()
  {
    return $this->pacUri;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
}


class_alias(ProxyInfo::class, 'Google_Service_AndroidManagement_ProxyInfo');
