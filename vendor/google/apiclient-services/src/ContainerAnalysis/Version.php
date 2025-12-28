<?php


namespace Google\Service\ContainerAnalysis;

class Version extends \Google\Model
{
  
  public const KIND_VERSION_KIND_UNSPECIFIED = 'VERSION_KIND_UNSPECIFIED';
  
  public const KIND_NORMAL = 'NORMAL';
  
  public const KIND_MINIMUM = 'MINIMUM';
  
  public const KIND_MAXIMUM = 'MAXIMUM';
  
  public $epoch;
  
  public $fullName;
  
  public $inclusive;
  
  public $kind;
  
  public $name;
  
  public $revision;

  
  public function setEpoch($epoch)
  {
    $this->epoch = $epoch;
  }
  
  public function getEpoch()
  {
    return $this->epoch;
  }
  
  public function setFullName($fullName)
  {
    $this->fullName = $fullName;
  }
  
  public function getFullName()
  {
    return $this->fullName;
  }
  
  public function setInclusive($inclusive)
  {
    $this->inclusive = $inclusive;
  }
  
  public function getInclusive()
  {
    return $this->inclusive;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRevision($revision)
  {
    $this->revision = $revision;
  }
  
  public function getRevision()
  {
    return $this->revision;
  }
}


class_alias(Version::class, 'Google_Service_ContainerAnalysis_Version');
