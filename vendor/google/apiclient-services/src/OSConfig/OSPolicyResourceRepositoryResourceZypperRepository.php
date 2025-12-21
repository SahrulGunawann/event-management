<?php


namespace Google\Service\OSConfig;

class OSPolicyResourceRepositoryResourceZypperRepository extends \Google\Collection
{
  protected $collection_key = 'gpgKeys';
  
  public $baseUrl;
  
  public $displayName;
  
  public $gpgKeys;
  
  public $id;

  
  public function setBaseUrl($baseUrl)
  {
    $this->baseUrl = $baseUrl;
  }
  
  public function getBaseUrl()
  {
    return $this->baseUrl;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setGpgKeys($gpgKeys)
  {
    $this->gpgKeys = $gpgKeys;
  }
  
  public function getGpgKeys()
  {
    return $this->gpgKeys;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(OSPolicyResourceRepositoryResourceZypperRepository::class, 'Google_Service_OSConfig_OSPolicyResourceRepositoryResourceZypperRepository');
