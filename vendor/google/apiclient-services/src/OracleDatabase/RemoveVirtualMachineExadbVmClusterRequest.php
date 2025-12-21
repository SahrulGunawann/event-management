<?php


namespace Google\Service\OracleDatabase;

class RemoveVirtualMachineExadbVmClusterRequest extends \Google\Collection
{
  protected $collection_key = 'hostnames';
  
  public $hostnames;
  
  public $requestId;

  
  public function setHostnames($hostnames)
  {
    $this->hostnames = $hostnames;
  }
  
  public function getHostnames()
  {
    return $this->hostnames;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(RemoveVirtualMachineExadbVmClusterRequest::class, 'Google_Service_OracleDatabase_RemoveVirtualMachineExadbVmClusterRequest');
