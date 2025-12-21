<?php


namespace Google\Service\AppHub;

class RegistrationType extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_EXCLUSIVE = 'EXCLUSIVE';
  
  public const TYPE_SHARED = 'SHARED';
  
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


class_alias(RegistrationType::class, 'Google_Service_AppHub_RegistrationType');
