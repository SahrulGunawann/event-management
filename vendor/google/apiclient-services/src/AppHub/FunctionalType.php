<?php


namespace Google\Service\AppHub;

class FunctionalType extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_AGENT = 'AGENT';
  
  public const TYPE_MCP_SERVER = 'MCP_SERVER';
  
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


class_alias(FunctionalType::class, 'Google_Service_AppHub_FunctionalType');
