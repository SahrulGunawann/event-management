<?php


namespace Google\Service\Container;

class SandboxConfig extends \Google\Model
{
  
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const TYPE_GVISOR = 'GVISOR';
  
  public $type;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(SandboxConfig::class, 'Google_Service_Container_SandboxConfig');
