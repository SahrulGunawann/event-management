<?php


namespace Google\Service\Dfareporting;

class OperatingSystemVersion extends \Google\Model
{
  
  public $id;
  
  public $kind;
  
  public $majorVersion;
  
  public $minorVersion;
  
  public $name;
  protected $operatingSystemType = OperatingSystem::class;
  protected $operatingSystemDataType = '';

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMajorVersion($majorVersion)
  {
    $this->majorVersion = $majorVersion;
  }
  
  public function getMajorVersion()
  {
    return $this->majorVersion;
  }
  
  public function setMinorVersion($minorVersion)
  {
    $this->minorVersion = $minorVersion;
  }
  
  public function getMinorVersion()
  {
    return $this->minorVersion;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOperatingSystem(OperatingSystem $operatingSystem)
  {
    $this->operatingSystem = $operatingSystem;
  }
  
  public function getOperatingSystem()
  {
    return $this->operatingSystem;
  }
}


class_alias(OperatingSystemVersion::class, 'Google_Service_Dfareporting_OperatingSystemVersion');
