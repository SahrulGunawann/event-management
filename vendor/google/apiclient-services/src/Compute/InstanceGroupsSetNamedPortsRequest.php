<?php


namespace Google\Service\Compute;

class InstanceGroupsSetNamedPortsRequest extends \Google\Collection
{
  protected $collection_key = 'namedPorts';
  
  public $fingerprint;
  protected $namedPortsType = NamedPort::class;
  protected $namedPortsDataType = 'array';

  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setNamedPorts($namedPorts)
  {
    $this->namedPorts = $namedPorts;
  }
  
  public function getNamedPorts()
  {
    return $this->namedPorts;
  }
}


class_alias(InstanceGroupsSetNamedPortsRequest::class, 'Google_Service_Compute_InstanceGroupsSetNamedPortsRequest');
