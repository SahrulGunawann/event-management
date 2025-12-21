<?php


namespace Google\Service\DataManager;

class UserProperties extends \Google\Collection
{
  
  public const CUSTOMER_TYPE_CUSTOMER_TYPE_UNSPECIFIED = 'CUSTOMER_TYPE_UNSPECIFIED';
  
  public const CUSTOMER_TYPE_NEW = 'NEW';
  
  public const CUSTOMER_TYPE_RETURNING = 'RETURNING';
  
  public const CUSTOMER_TYPE_REENGAGED = 'REENGAGED';
  
  public const CUSTOMER_VALUE_BUCKET_CUSTOMER_VALUE_BUCKET_UNSPECIFIED = 'CUSTOMER_VALUE_BUCKET_UNSPECIFIED';
  
  public const CUSTOMER_VALUE_BUCKET_LOW = 'LOW';
  
  public const CUSTOMER_VALUE_BUCKET_MEDIUM = 'MEDIUM';
  
  public const CUSTOMER_VALUE_BUCKET_HIGH = 'HIGH';
  protected $collection_key = 'additionalUserProperties';
  protected $additionalUserPropertiesType = UserProperty::class;
  protected $additionalUserPropertiesDataType = 'array';
  
  public $customerType;
  
  public $customerValueBucket;

  
  public function setAdditionalUserProperties($additionalUserProperties)
  {
    $this->additionalUserProperties = $additionalUserProperties;
  }
  
  public function getAdditionalUserProperties()
  {
    return $this->additionalUserProperties;
  }
  
  public function setCustomerType($customerType)
  {
    $this->customerType = $customerType;
  }
  
  public function getCustomerType()
  {
    return $this->customerType;
  }
  
  public function setCustomerValueBucket($customerValueBucket)
  {
    $this->customerValueBucket = $customerValueBucket;
  }
  
  public function getCustomerValueBucket()
  {
    return $this->customerValueBucket;
  }
}


class_alias(UserProperties::class, 'Google_Service_DataManager_UserProperties');
