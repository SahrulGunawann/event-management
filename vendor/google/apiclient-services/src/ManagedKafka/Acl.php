<?php


namespace Google\Service\ManagedKafka;

class Acl extends \Google\Collection
{
  protected $collection_key = 'aclEntries';
  protected $aclEntriesType = AclEntry::class;
  protected $aclEntriesDataType = 'array';
  
  public $etag;
  
  public $name;
  
  public $patternType;
  
  public $resourceName;
  
  public $resourceType;

  
  public function setAclEntries($aclEntries)
  {
    $this->aclEntries = $aclEntries;
  }
  
  public function getAclEntries()
  {
    return $this->aclEntries;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPatternType($patternType)
  {
    $this->patternType = $patternType;
  }
  
  public function getPatternType()
  {
    return $this->patternType;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
}


class_alias(Acl::class, 'Google_Service_ManagedKafka_Acl');
