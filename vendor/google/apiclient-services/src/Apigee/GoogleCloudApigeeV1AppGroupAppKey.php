<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1AppGroupAppKey extends \Google\Collection
{
  protected $collection_key = 'scopes';
  protected $apiProductsType = GoogleCloudApigeeV1APIProductAssociation::class;
  protected $apiProductsDataType = 'array';
  protected $attributesType = GoogleCloudApigeeV1Attribute::class;
  protected $attributesDataType = 'array';
  
  public $consumerKey;
  
  public $consumerSecret;
  
  public $expiresAt;
  
  public $expiresInSeconds;
  
  public $issuedAt;
  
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
  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setConsumerKey($consumerKey)
  {
    $this->consumerKey = $consumerKey;
  }
  
  public function getConsumerKey()
  {
    return $this->consumerKey;
  }
  
  public function setConsumerSecret($consumerSecret)
  {
    $this->consumerSecret = $consumerSecret;
  }
  
  public function getConsumerSecret()
  {
    return $this->consumerSecret;
  }
  
  public function setExpiresAt($expiresAt)
  {
    $this->expiresAt = $expiresAt;
  }
  
  public function getExpiresAt()
  {
    return $this->expiresAt;
  }
  
  public function setExpiresInSeconds($expiresInSeconds)
  {
    $this->expiresInSeconds = $expiresInSeconds;
  }
  
  public function getExpiresInSeconds()
  {
    return $this->expiresInSeconds;
  }
  
  public function setIssuedAt($issuedAt)
  {
    $this->issuedAt = $issuedAt;
  }
  
  public function getIssuedAt()
  {
    return $this->issuedAt;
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


class_alias(GoogleCloudApigeeV1AppGroupAppKey::class, 'Google_Service_Apigee_GoogleCloudApigeeV1AppGroupAppKey');
