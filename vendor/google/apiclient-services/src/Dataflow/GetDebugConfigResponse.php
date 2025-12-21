<?php


namespace Google\Service\Dataflow;

class GetDebugConfigResponse extends \Google\Model
{
  
  public $config;

  
  public function setConfig($config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
}


class_alias(GetDebugConfigResponse::class, 'Google_Service_Dataflow_GetDebugConfigResponse');
