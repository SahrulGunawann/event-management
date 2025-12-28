<?php


namespace Google\Service\GKEHub;

class Origin extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_FLEET = 'FLEET';
  
  public const TYPE_FLEET_OUT_OF_SYNC = 'FLEET_OUT_OF_SYNC';
  
  public const TYPE_USER = 'USER';
  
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


class_alias(Origin::class, 'Google_Service_GKEHub_Origin');
