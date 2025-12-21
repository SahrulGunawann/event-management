<?php


namespace Google\Service\ManagedKafka;

class SchemaConfig extends \Google\Model
{
  
  public const COMPATIBILITY_NONE = 'NONE';
  
  public const COMPATIBILITY_BACKWARD = 'BACKWARD';
  
  public const COMPATIBILITY_BACKWARD_TRANSITIVE = 'BACKWARD_TRANSITIVE';
  
  public const COMPATIBILITY_FORWARD = 'FORWARD';
  
  public const COMPATIBILITY_FORWARD_TRANSITIVE = 'FORWARD_TRANSITIVE';
  
  public const COMPATIBILITY_FULL = 'FULL';
  
  public const COMPATIBILITY_FULL_TRANSITIVE = 'FULL_TRANSITIVE';
  
  public $alias;
  
  public $compatibility;
  
  public $normalize;

  
  public function setAlias($alias)
  {
    $this->alias = $alias;
  }
  
  public function getAlias()
  {
    return $this->alias;
  }
  
  public function setCompatibility($compatibility)
  {
    $this->compatibility = $compatibility;
  }
  
  public function getCompatibility()
  {
    return $this->compatibility;
  }
  
  public function setNormalize($normalize)
  {
    $this->normalize = $normalize;
  }
  
  public function getNormalize()
  {
    return $this->normalize;
  }
}


class_alias(SchemaConfig::class, 'Google_Service_ManagedKafka_SchemaConfig');
