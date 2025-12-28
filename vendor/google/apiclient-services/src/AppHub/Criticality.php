<?php


namespace Google\Service\AppHub;

class Criticality extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_MISSION_CRITICAL = 'MISSION_CRITICAL';
  
  public const TYPE_HIGH = 'HIGH';
  
  public const TYPE_MEDIUM = 'MEDIUM';
  
  public const TYPE_LOW = 'LOW';
  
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


class_alias(Criticality::class, 'Google_Service_AppHub_Criticality');
