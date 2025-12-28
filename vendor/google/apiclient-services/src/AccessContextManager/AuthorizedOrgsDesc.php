<?php


namespace Google\Service\AccessContextManager;

class AuthorizedOrgsDesc extends \Google\Collection
{
  
  public const ASSET_TYPE_ASSET_TYPE_UNSPECIFIED = 'ASSET_TYPE_UNSPECIFIED';
  
  public const ASSET_TYPE_ASSET_TYPE_DEVICE = 'ASSET_TYPE_DEVICE';
  
  public const ASSET_TYPE_ASSET_TYPE_CREDENTIAL_STRENGTH = 'ASSET_TYPE_CREDENTIAL_STRENGTH';
  
  public const AUTHORIZATION_DIRECTION_AUTHORIZATION_DIRECTION_UNSPECIFIED = 'AUTHORIZATION_DIRECTION_UNSPECIFIED';
  
  public const AUTHORIZATION_DIRECTION_AUTHORIZATION_DIRECTION_TO = 'AUTHORIZATION_DIRECTION_TO';
  
  public const AUTHORIZATION_DIRECTION_AUTHORIZATION_DIRECTION_FROM = 'AUTHORIZATION_DIRECTION_FROM';
  
  public const AUTHORIZATION_TYPE_AUTHORIZATION_TYPE_UNSPECIFIED = 'AUTHORIZATION_TYPE_UNSPECIFIED';
  
  public const AUTHORIZATION_TYPE_AUTHORIZATION_TYPE_TRUST = 'AUTHORIZATION_TYPE_TRUST';
  protected $collection_key = 'orgs';
  
  public $assetType;
  
  public $authorizationDirection;
  
  public $authorizationType;
  
  public $name;
  
  public $orgs;

  
  public function setAssetType($assetType)
  {
    $this->assetType = $assetType;
  }
  
  public function getAssetType()
  {
    return $this->assetType;
  }
  
  public function setAuthorizationDirection($authorizationDirection)
  {
    $this->authorizationDirection = $authorizationDirection;
  }
  
  public function getAuthorizationDirection()
  {
    return $this->authorizationDirection;
  }
  
  public function setAuthorizationType($authorizationType)
  {
    $this->authorizationType = $authorizationType;
  }
  
  public function getAuthorizationType()
  {
    return $this->authorizationType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrgs($orgs)
  {
    $this->orgs = $orgs;
  }
  
  public function getOrgs()
  {
    return $this->orgs;
  }
}


class_alias(AuthorizedOrgsDesc::class, 'Google_Service_AccessContextManager_AuthorizedOrgsDesc');
