<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1App extends \Google\Collection
{
  protected $collection_key = 'scopes';
  protected $apiProductsType = GoogleCloudApigeeV1ApiProductRef::class;
  protected $apiProductsDataType = 'array';
  
  public $appGroup;
  
  public $appId;
  protected $attributesType = GoogleCloudApigeeV1Attribute::class;
  protected $attributesDataType = 'array';
  
  public $callbackUrl;
  
  public $companyName;
  
  public $createdAt;
  protected $credentialsType = GoogleCloudApigeeV1Credential::class;
  protected $credentialsDataType = 'array';
  
  public $developerEmail;
  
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
  
  public function setAppGroup($appGroup)
  {
    $this->appGroup = $appGroup;
  }
  
  public function getAppGroup()
  {
    return $this->appGroup;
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
  
  public function setCompanyName($companyName)
  {
    $this->companyName = $companyName;
  }
  
  public function getCompanyName()
  {
    return $this->companyName;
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
  
  public function setDeveloperEmail($developerEmail)
  {
    $this->developerEmail = $developerEmail;
  }
  
  public function getDeveloperEmail()
  {
    return $this->developerEmail;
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


class_alias(GoogleCloudApigeeV1App::class, 'Google_Service_Apigee_GoogleCloudApigeeV1App');
