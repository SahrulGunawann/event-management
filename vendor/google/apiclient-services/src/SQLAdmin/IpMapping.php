<?php


namespace Google\Service\SQLAdmin;

class IpMapping extends \Google\Model
{
  
  public const TYPE_SQL_IP_ADDRESS_TYPE_UNSPECIFIED = 'SQL_IP_ADDRESS_TYPE_UNSPECIFIED';
  
  public const TYPE_PRIMARY = 'PRIMARY';
  
  public const TYPE_OUTGOING = 'OUTGOING';
  
  public const TYPE_PRIVATE = 'PRIVATE';
  
  public const TYPE_MIGRATED_1ST_GEN = 'MIGRATED_1ST_GEN';
  
  public $ipAddress;
  
  public $timeToRetire;
  
  public $type;

  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setTimeToRetire($timeToRetire)
  {
    $this->timeToRetire = $timeToRetire;
  }
  
  public function getTimeToRetire()
  {
    return $this->timeToRetire;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(IpMapping::class, 'Google_Service_SQLAdmin_IpMapping');
