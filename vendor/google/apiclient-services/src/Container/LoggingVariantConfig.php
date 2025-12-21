<?php


namespace Google\Service\Container;

class LoggingVariantConfig extends \Google\Model
{
  
  public const VARIANT_VARIANT_UNSPECIFIED = 'VARIANT_UNSPECIFIED';
  
  public const VARIANT_DEFAULT = 'DEFAULT';
  
  public const VARIANT_MAX_THROUGHPUT = 'MAX_THROUGHPUT';
  
  public $variant;

  
  public function setVariant($variant)
  {
    $this->variant = $variant;
  }
  
  public function getVariant()
  {
    return $this->variant;
  }
}


class_alias(LoggingVariantConfig::class, 'Google_Service_Container_LoggingVariantConfig');
