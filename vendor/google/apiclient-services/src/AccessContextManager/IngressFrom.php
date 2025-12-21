<?php


namespace Google\Service\AccessContextManager;

class IngressFrom extends \Google\Collection
{
  
  public const IDENTITY_TYPE_IDENTITY_TYPE_UNSPECIFIED = 'IDENTITY_TYPE_UNSPECIFIED';
  
  public const IDENTITY_TYPE_ANY_IDENTITY = 'ANY_IDENTITY';
  
  public const IDENTITY_TYPE_ANY_USER_ACCOUNT = 'ANY_USER_ACCOUNT';
  
  public const IDENTITY_TYPE_ANY_SERVICE_ACCOUNT = 'ANY_SERVICE_ACCOUNT';
  protected $collection_key = 'sources';
  
  public $identities;
  
  public $identityType;
  protected $sourcesType = IngressSource::class;
  protected $sourcesDataType = 'array';

  
  public function setIdentities($identities)
  {
    $this->identities = $identities;
  }
  
  public function getIdentities()
  {
    return $this->identities;
  }
  
  public function setIdentityType($identityType)
  {
    $this->identityType = $identityType;
  }
  
  public function getIdentityType()
  {
    return $this->identityType;
  }
  
  public function setSources($sources)
  {
    $this->sources = $sources;
  }
  
  public function getSources()
  {
    return $this->sources;
  }
}


class_alias(IngressFrom::class, 'Google_Service_AccessContextManager_IngressFrom');
