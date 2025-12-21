<?php


namespace Google\Service\Container;

class NodePoolLoggingConfig extends \Google\Model
{
  protected $variantConfigType = LoggingVariantConfig::class;
  protected $variantConfigDataType = '';

  
  public function setVariantConfig(LoggingVariantConfig $variantConfig)
  {
    $this->variantConfig = $variantConfig;
  }
  
  public function getVariantConfig()
  {
    return $this->variantConfig;
  }
}


class_alias(NodePoolLoggingConfig::class, 'Google_Service_Container_NodePoolLoggingConfig');
