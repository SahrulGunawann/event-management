<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaProperty extends \Google\Model
{
  
  public const INDUSTRY_CATEGORY_INDUSTRY_CATEGORY_UNSPECIFIED = 'INDUSTRY_CATEGORY_UNSPECIFIED';
  
  public const INDUSTRY_CATEGORY_AUTOMOTIVE = 'AUTOMOTIVE';
  
  public const INDUSTRY_CATEGORY_BUSINESS_AND_INDUSTRIAL_MARKETS = 'BUSINESS_AND_INDUSTRIAL_MARKETS';
  
  public const INDUSTRY_CATEGORY_FINANCE = 'FINANCE';
  
  public const INDUSTRY_CATEGORY_HEALTHCARE = 'HEALTHCARE';
  
  public const INDUSTRY_CATEGORY_TECHNOLOGY = 'TECHNOLOGY';
  
  public const INDUSTRY_CATEGORY_TRAVEL = 'TRAVEL';
  
  public const INDUSTRY_CATEGORY_OTHER = 'OTHER';
  
  public const INDUSTRY_CATEGORY_ARTS_AND_ENTERTAINMENT = 'ARTS_AND_ENTERTAINMENT';
  
  public const INDUSTRY_CATEGORY_BEAUTY_AND_FITNESS = 'BEAUTY_AND_FITNESS';
  
  public const INDUSTRY_CATEGORY_BOOKS_AND_LITERATURE = 'BOOKS_AND_LITERATURE';
  
  public const INDUSTRY_CATEGORY_FOOD_AND_DRINK = 'FOOD_AND_DRINK';
  
  public const INDUSTRY_CATEGORY_GAMES = 'GAMES';
  
  public const INDUSTRY_CATEGORY_HOBBIES_AND_LEISURE = 'HOBBIES_AND_LEISURE';
  
  public const INDUSTRY_CATEGORY_HOME_AND_GARDEN = 'HOME_AND_GARDEN';
  
  public const INDUSTRY_CATEGORY_INTERNET_AND_TELECOM = 'INTERNET_AND_TELECOM';
  
  public const INDUSTRY_CATEGORY_LAW_AND_GOVERNMENT = 'LAW_AND_GOVERNMENT';
  
  public const INDUSTRY_CATEGORY_NEWS = 'NEWS';
  
  public const INDUSTRY_CATEGORY_ONLINE_COMMUNITIES = 'ONLINE_COMMUNITIES';
  
  public const INDUSTRY_CATEGORY_PEOPLE_AND_SOCIETY = 'PEOPLE_AND_SOCIETY';
  
  public const INDUSTRY_CATEGORY_PETS_AND_ANIMALS = 'PETS_AND_ANIMALS';
  
  public const INDUSTRY_CATEGORY_REAL_ESTATE = 'REAL_ESTATE';
  
  public const INDUSTRY_CATEGORY_REFERENCE = 'REFERENCE';
  
  public const INDUSTRY_CATEGORY_SCIENCE = 'SCIENCE';
  
  public const INDUSTRY_CATEGORY_SPORTS = 'SPORTS';
  
  public const INDUSTRY_CATEGORY_JOBS_AND_EDUCATION = 'JOBS_AND_EDUCATION';
  
  public const INDUSTRY_CATEGORY_SHOPPING = 'SHOPPING';
  
  public const PROPERTY_TYPE_PROPERTY_TYPE_UNSPECIFIED = 'PROPERTY_TYPE_UNSPECIFIED';
  
  public const PROPERTY_TYPE_PROPERTY_TYPE_ORDINARY = 'PROPERTY_TYPE_ORDINARY';
  
  public const PROPERTY_TYPE_PROPERTY_TYPE_SUBPROPERTY = 'PROPERTY_TYPE_SUBPROPERTY';
  
  public const PROPERTY_TYPE_PROPERTY_TYPE_ROLLUP = 'PROPERTY_TYPE_ROLLUP';
  
  public const SERVICE_LEVEL_SERVICE_LEVEL_UNSPECIFIED = 'SERVICE_LEVEL_UNSPECIFIED';
  
  public const SERVICE_LEVEL_GOOGLE_ANALYTICS_STANDARD = 'GOOGLE_ANALYTICS_STANDARD';
  
  public const SERVICE_LEVEL_GOOGLE_ANALYTICS_360 = 'GOOGLE_ANALYTICS_360';
  
  public $account;
  
  public $createTime;
  
  public $currencyCode;
  
  public $deleteTime;
  
  public $displayName;
  
  public $expireTime;
  
  public $industryCategory;
  
  public $name;
  
  public $parent;
  
  public $propertyType;
  
  public $serviceLevel;
  
  public $timeZone;
  
  public $updateTime;

  
  public function setAccount($account)
  {
    $this->account = $account;
  }
  
  public function getAccount()
  {
    return $this->account;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setIndustryCategory($industryCategory)
  {
    $this->industryCategory = $industryCategory;
  }
  
  public function getIndustryCategory()
  {
    return $this->industryCategory;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setPropertyType($propertyType)
  {
    $this->propertyType = $propertyType;
  }
  
  public function getPropertyType()
  {
    return $this->propertyType;
  }
  
  public function setServiceLevel($serviceLevel)
  {
    $this->serviceLevel = $serviceLevel;
  }
  
  public function getServiceLevel()
  {
    return $this->serviceLevel;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleAnalyticsAdminV1betaProperty::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaProperty');
