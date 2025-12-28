<?php


namespace Google\Service\Compute;

class PreservedStatePreservedNetworkIp extends \Google\Model
{
  public const AUTO_DELETE_NEVER = 'NEVER';
  public const AUTO_DELETE_ON_PERMANENT_INSTANCE_DELETION = 'ON_PERMANENT_INSTANCE_DELETION';
  
  public $autoDelete;
  protected $ipAddressType = PreservedStatePreservedNetworkIpIpAddress::class;
  protected $ipAddressDataType = '';

  
  public function setAutoDelete($autoDelete)
  {
    $this->autoDelete = $autoDelete;
  }
  
  public function getAutoDelete()
  {
    return $this->autoDelete;
  }
  
  public function setIpAddress(PreservedStatePreservedNetworkIpIpAddress $ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
}


class_alias(PreservedStatePreservedNetworkIp::class, 'Google_Service_Compute_PreservedStatePreservedNetworkIp');
