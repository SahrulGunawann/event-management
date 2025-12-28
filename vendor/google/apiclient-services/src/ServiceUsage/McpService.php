<?php


namespace Google\Service\ServiceUsage;

class McpService extends \Google\Model
{
  
  public $service;

  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(McpService::class, 'Google_Service_ServiceUsage_McpService');
