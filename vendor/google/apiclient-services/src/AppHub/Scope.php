<?php


namespace Google\Service\AppHub;

class Scope extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_REGIONAL = 'REGIONAL';
  
  public const TYPE_GLOBAL = 'GLOBAL';
  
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


class_alias(Scope::class, 'Google_Service_AppHub_Scope');
