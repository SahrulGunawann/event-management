<?php


namespace Google\Service\OSConfig;

class OSPolicyResourceRepositoryResourceAptRepository extends \Google\Collection
{
  
  public const ARCHIVE_TYPE_ARCHIVE_TYPE_UNSPECIFIED = 'ARCHIVE_TYPE_UNSPECIFIED';
  
  public const ARCHIVE_TYPE_DEB = 'DEB';
  
  public const ARCHIVE_TYPE_DEB_SRC = 'DEB_SRC';
  protected $collection_key = 'components';
  
  public $archiveType;
  
  public $components;
  
  public $distribution;
  
  public $gpgKey;
  
  public $uri;

  
  public function setArchiveType($archiveType)
  {
    $this->archiveType = $archiveType;
  }
  
  public function getArchiveType()
  {
    return $this->archiveType;
  }
  
  public function setComponents($components)
  {
    $this->components = $components;
  }
  
  public function getComponents()
  {
    return $this->components;
  }
  
  public function setDistribution($distribution)
  {
    $this->distribution = $distribution;
  }
  
  public function getDistribution()
  {
    return $this->distribution;
  }
  
  public function setGpgKey($gpgKey)
  {
    $this->gpgKey = $gpgKey;
  }
  
  public function getGpgKey()
  {
    return $this->gpgKey;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(OSPolicyResourceRepositoryResourceAptRepository::class, 'Google_Service_OSConfig_OSPolicyResourceRepositoryResourceAptRepository');
