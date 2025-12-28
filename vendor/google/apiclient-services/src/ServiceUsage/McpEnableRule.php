<?php


namespace Google\Service\ServiceUsage;

class McpEnableRule extends \Google\Collection
{
  protected $collection_key = 'mcpServices';
  protected $mcpServicesType = McpService::class;
  protected $mcpServicesDataType = 'array';

  
  public function setMcpServices($mcpServices)
  {
    $this->mcpServices = $mcpServices;
  }
  
  public function getMcpServices()
  {
    return $this->mcpServices;
  }
}


class_alias(McpEnableRule::class, 'Google_Service_ServiceUsage_McpEnableRule');
