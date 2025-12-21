<?php


namespace Google\Service\Merchant;

class ProductStatusChangeMessage extends \Google\Collection
{
  
  public const ATTRIBUTE_ATTRIBUTE_UNSPECIFIED = 'ATTRIBUTE_UNSPECIFIED';
  
  public const ATTRIBUTE_STATUS = 'STATUS';
  
  public const RESOURCE_TYPE_RESOURCE_UNSPECIFIED = 'RESOURCE_UNSPECIFIED';
  
  public const RESOURCE_TYPE_PRODUCT = 'PRODUCT';
  protected $collection_key = 'changes';
  
  public $account;
  
  public $attribute;
  protected $changesType = ProductChange::class;
  protected $changesDataType = 'array';
  
  public $eventTime;
  
  public $expirationTime;
  
  public $managingAccount;
  
  public $resource;
  
  public $resourceId;
  
  public $resourceType;

  
  public function setAccount($account)
  {
    $this->account = $account;
  }
  
  public function getAccount()
  {
    return $this->account;
  }
  
  public function setAttribute($attribute)
  {
    $this->attribute = $attribute;
  }
  
  public function getAttribute()
  {
    return $this->attribute;
  }
  
  public function setChanges($changes)
  {
    $this->changes = $changes;
  }
  
  public function getChanges()
  {
    return $this->changes;
  }
  
  public function setEventTime($eventTime)
  {
    $this->eventTime = $eventTime;
  }
  
  public function getEventTime()
  {
    return $this->eventTime;
  }
  
  public function setExpirationTime($expirationTime)
  {
    $this->expirationTime = $expirationTime;
  }
  
  public function getExpirationTime()
  {
    return $this->expirationTime;
  }
  
  public function setManagingAccount($managingAccount)
  {
    $this->managingAccount = $managingAccount;
  }
  
  public function getManagingAccount()
  {
    return $this->managingAccount;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setResourceId($resourceId)
  {
    $this->resourceId = $resourceId;
  }
  
  public function getResourceId()
  {
    return $this->resourceId;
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


class_alias(ProductStatusChangeMessage::class, 'Google_Service_Merchant_ProductStatusChangeMessage');
