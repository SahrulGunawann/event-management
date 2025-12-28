<?php


namespace Google\Service\Directory;

class Privilege extends \Google\Collection
{
  protected $collection_key = 'childPrivileges';
  protected $childPrivilegesType = Privilege::class;
  protected $childPrivilegesDataType = 'array';
  
  public $etag;
  
  public $isOuScopable;
  
  public $kind;
  
  public $privilegeName;
  
  public $serviceId;
  
  public $serviceName;

  
  public function setChildPrivileges($childPrivileges)
  {
    $this->childPrivileges = $childPrivileges;
  }
  
  public function getChildPrivileges()
  {
    return $this->childPrivileges;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setIsOuScopable($isOuScopable)
  {
    $this->isOuScopable = $isOuScopable;
  }
  
  public function getIsOuScopable()
  {
    return $this->isOuScopable;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPrivilegeName($privilegeName)
  {
    $this->privilegeName = $privilegeName;
  }
  
  public function getPrivilegeName()
  {
    return $this->privilegeName;
  }
  
  public function setServiceId($serviceId)
  {
    $this->serviceId = $serviceId;
  }
  
  public function getServiceId()
  {
    return $this->serviceId;
  }
  
  public function setServiceName($serviceName)
  {
    $this->serviceName = $serviceName;
  }
  
  public function getServiceName()
  {
    return $this->serviceName;
  }
}


class_alias(Privilege::class, 'Google_Service_Directory_Privilege');
