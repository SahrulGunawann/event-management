<?php


namespace Google\Service\AppHub;

class Environment extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_PRODUCTION = 'PRODUCTION';
  
  public const TYPE_STAGING = 'STAGING';
  
  public const TYPE_TEST = 'TEST';
  
  public const TYPE_DEVELOPMENT = 'DEVELOPMENT';
  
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


class_alias(Environment::class, 'Google_Service_AppHub_Environment');
