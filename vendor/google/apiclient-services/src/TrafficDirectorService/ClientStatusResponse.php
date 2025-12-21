<?php


namespace Google\Service\TrafficDirectorService;

class ClientStatusResponse extends \Google\Collection
{
  protected $collection_key = 'config';
  protected $configType = ClientConfig::class;
  protected $configDataType = 'array';

  
  public function setConfig($config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
}


class_alias(ClientStatusResponse::class, 'Google_Service_TrafficDirectorService_ClientStatusResponse');
