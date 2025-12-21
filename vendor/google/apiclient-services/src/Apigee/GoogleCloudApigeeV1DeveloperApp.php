<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1DeveloperApp extends \Google\Collection
{
  protected $collection_key = 'scopes';
  
  public $apiProducts;
  
  public $appFamily;
  
  public $appId;
  protected $attributesType = GoogleCloudApigeeV1Attribute::class;
  protected $attributesDataType = 'array';
  
  public $callbackUrl;
  
  public $createdAt;
  protected $credentialsType = GoogleCloudApigeeV1Credential::class;
  protected $credentialsDataType = 'array';
  
  public $developerId;
  
  public $keyExpiresIn;
  
  public $lastModifiedAt;
  
  public $name;
  
  public $scopes;
  
  public $status;

  
  public function setApiProducts($apiProducts)
  {
    $this->apiProducts = $apiProducts;
  }
  
  public function getApiProducts()
  {
    return $this->apiProducts;
  }
  
  public function setAppFamily($appFamily)
  {
    $this->appFamily = $appFamily;
  }
  
  public function getAppFamily()
  {
    return $this->appFamily;
  }
  
  public function setAppId($appId)
  {
    $this->appId = $appId;
  }
  
  public function getAppId()
  {
    return $this->appId;
  }
  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setCallbackUrl($callbackUrl)
  {
    $this->callbackUrl = $callbackUrl;
  }
  
  public function getCallbackUrl()
  {
    return $this->callbackUrl;
  }
  
  public function setCreatedAt($createdAt)
  {
    $this->createdAt = $createdAt;
  }
  
  public function getCreatedAt()
  {
    return $this->createdAt;
  }
  
  public function setCredentials($credentials)
  {
    $this->credentials = $credentials;
  }
  
  public function getCredentials()
  {
    return $this->credentials;
  }
  
  public function setDeveloperId($developerId)
  {
    $this->developerId = $developerId;
  }
  
  public function getDeveloperId()
  {
    return $this->developerId;
  }
  
  public function setKeyExpiresIn($keyExpiresIn)
  {
    $this->keyExpiresIn = $keyExpiresIn;
  }
  
  public function getKeyExpiresIn()
  {
    return $this->keyExpiresIn;
  }
  
  public function setLastModifiedAt($lastModifiedAt)
  {
    $this->lastModifiedAt = $lastModifiedAt;
  }
  
  public function getLastModifiedAt()
  {
    return $this->lastModifiedAt;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setScopes($scopes)
  {
    $this->scopes = $scopes;
  }
  
  public function getScopes()
  {
    return $this->scopes;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(GoogleCloudApigeeV1DeveloperApp::class, 'Google_Service_Apigee_GoogleCloudApigeeV1DeveloperApp');
