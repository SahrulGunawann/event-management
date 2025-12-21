<?php


namespace Google\Service\Dfareporting;

class FloodlightActivity extends \Google\Collection
{
  public const CACHE_BUSTING_TYPE_JAVASCRIPT = 'JAVASCRIPT';
  public const CACHE_BUSTING_TYPE_ACTIVE_SERVER_PAGE = 'ACTIVE_SERVER_PAGE';
  public const CACHE_BUSTING_TYPE_JSP = 'JSP';
  public const CACHE_BUSTING_TYPE_PHP = 'PHP';
  public const CACHE_BUSTING_TYPE_COLD_FUSION = 'COLD_FUSION';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_DEFAULT = 'CONVERSION_CATEGORY_DEFAULT';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_PURCHASE = 'CONVERSION_CATEGORY_PURCHASE';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_SIGNUP = 'CONVERSION_CATEGORY_SIGNUP';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_PAGE_VIEW = 'CONVERSION_CATEGORY_PAGE_VIEW';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_DOWNLOAD = 'CONVERSION_CATEGORY_DOWNLOAD';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_BOOM_EVENT = 'CONVERSION_CATEGORY_BOOM_EVENT';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_ADD_TO_CART = 'CONVERSION_CATEGORY_ADD_TO_CART';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_BEGIN_CHECKOUT = 'CONVERSION_CATEGORY_BEGIN_CHECKOUT';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_SUBSCRIBE_PAID = 'CONVERSION_CATEGORY_SUBSCRIBE_PAID';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_SUBSCRIBE_FREE = 'CONVERSION_CATEGORY_SUBSCRIBE_FREE';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_PHONE_CALL_LEAD = 'CONVERSION_CATEGORY_PHONE_CALL_LEAD';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_IMPORTED_LEAD = 'CONVERSION_CATEGORY_IMPORTED_LEAD';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_SUBMIT_LEAD_FORM = 'CONVERSION_CATEGORY_SUBMIT_LEAD_FORM';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_BOOK_APPOINTMENT = 'CONVERSION_CATEGORY_BOOK_APPOINTMENT';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_REQUEST_QUOTE = 'CONVERSION_CATEGORY_REQUEST_QUOTE';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_GET_DIRECTIONS = 'CONVERSION_CATEGORY_GET_DIRECTIONS';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_OUTBOUND_CLICK = 'CONVERSION_CATEGORY_OUTBOUND_CLICK';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_CONTACT = 'CONVERSION_CATEGORY_CONTACT';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_VIEW_KEY_PAGE = 'CONVERSION_CATEGORY_VIEW_KEY_PAGE';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_ENGAGEMENT = 'CONVERSION_CATEGORY_ENGAGEMENT';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_STORE_VISIT = 'CONVERSION_CATEGORY_STORE_VISIT';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_STORE_SALE = 'CONVERSION_CATEGORY_STORE_SALE';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_QUALIFIED_LEAD = 'CONVERSION_CATEGORY_QUALIFIED_LEAD';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_CONVERTED_LEAD = 'CONVERSION_CATEGORY_CONVERTED_LEAD';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_IN_APP_AD_REVENUE = 'CONVERSION_CATEGORY_IN_APP_AD_REVENUE';
  
  public const CONVERSION_CATEGORY_CONVERSION_CATEGORY_MESSAGE_LEAD = 'CONVERSION_CATEGORY_MESSAGE_LEAD';
  
  public const COUNTING_METHOD_STANDARD_COUNTING = 'STANDARD_COUNTING';
  
  public const COUNTING_METHOD_UNIQUE_COUNTING = 'UNIQUE_COUNTING';
  
  public const COUNTING_METHOD_SESSION_COUNTING = 'SESSION_COUNTING';
  
  public const COUNTING_METHOD_TRANSACTIONS_COUNTING = 'TRANSACTIONS_COUNTING';
  
  public const COUNTING_METHOD_ITEMS_SOLD_COUNTING = 'ITEMS_SOLD_COUNTING';
  public const FLOODLIGHT_ACTIVITY_GROUP_TYPE_COUNTER = 'COUNTER';
  public const FLOODLIGHT_ACTIVITY_GROUP_TYPE_SALE = 'SALE';
  public const FLOODLIGHT_TAG_TYPE_IFRAME = 'IFRAME';
  public const FLOODLIGHT_TAG_TYPE_IMAGE = 'IMAGE';
  public const FLOODLIGHT_TAG_TYPE_GLOBAL_SITE_TAG = 'GLOBAL_SITE_TAG';
  public const STATUS_ACTIVE = 'ACTIVE';
  public const STATUS_ARCHIVED_AND_DISABLED = 'ARCHIVED_AND_DISABLED';
  public const STATUS_ARCHIVED = 'ARCHIVED';
  public const STATUS_DISABLED_POLICY = 'DISABLED_POLICY';
  public const TAG_FORMAT_HTML = 'HTML';
  public const TAG_FORMAT_XHTML = 'XHTML';
  protected $collection_key = 'userDefinedVariableTypes';
  
  public $accountId;
  
  public $advertiserId;
  protected $advertiserIdDimensionValueType = DimensionValue::class;
  protected $advertiserIdDimensionValueDataType = '';
  
  public $attributionEnabled;
  
  public $cacheBustingType;
  
  public $conversionCategory;
  
  public $countingMethod;
  protected $defaultTagsType = FloodlightActivityDynamicTag::class;
  protected $defaultTagsDataType = 'array';
  
  public $expectedUrl;
  
  public $floodlightActivityGroupId;
  
  public $floodlightActivityGroupName;
  
  public $floodlightActivityGroupTagString;
  
  public $floodlightActivityGroupType;
  
  public $floodlightConfigurationId;
  protected $floodlightConfigurationIdDimensionValueType = DimensionValue::class;
  protected $floodlightConfigurationIdDimensionValueDataType = '';
  
  public $floodlightTagType;
  
  public $id;
  protected $idDimensionValueType = DimensionValue::class;
  protected $idDimensionValueDataType = '';
  
  public $kind;
  
  public $name;
  
  public $notes;
  protected $publisherTagsType = FloodlightActivityPublisherDynamicTag::class;
  protected $publisherTagsDataType = 'array';
  
  public $secure;
  
  public $sslCompliant;
  
  public $sslRequired;
  
  public $status;
  
  public $subaccountId;
  
  public $tagFormat;
  
  public $tagString;
  
  public $userDefinedVariableTypes;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setAdvertiserIdDimensionValue(DimensionValue $advertiserIdDimensionValue)
  {
    $this->advertiserIdDimensionValue = $advertiserIdDimensionValue;
  }
  
  public function getAdvertiserIdDimensionValue()
  {
    return $this->advertiserIdDimensionValue;
  }
  
  public function setAttributionEnabled($attributionEnabled)
  {
    $this->attributionEnabled = $attributionEnabled;
  }
  
  public function getAttributionEnabled()
  {
    return $this->attributionEnabled;
  }
  
  public function setCacheBustingType($cacheBustingType)
  {
    $this->cacheBustingType = $cacheBustingType;
  }
  
  public function getCacheBustingType()
  {
    return $this->cacheBustingType;
  }
  
  public function setConversionCategory($conversionCategory)
  {
    $this->conversionCategory = $conversionCategory;
  }
  
  public function getConversionCategory()
  {
    return $this->conversionCategory;
  }
  
  public function setCountingMethod($countingMethod)
  {
    $this->countingMethod = $countingMethod;
  }
  
  public function getCountingMethod()
  {
    return $this->countingMethod;
  }
  
  public function setDefaultTags($defaultTags)
  {
    $this->defaultTags = $defaultTags;
  }
  
  public function getDefaultTags()
  {
    return $this->defaultTags;
  }
  
  public function setExpectedUrl($expectedUrl)
  {
    $this->expectedUrl = $expectedUrl;
  }
  
  public function getExpectedUrl()
  {
    return $this->expectedUrl;
  }
  
  public function setFloodlightActivityGroupId($floodlightActivityGroupId)
  {
    $this->floodlightActivityGroupId = $floodlightActivityGroupId;
  }
  
  public function getFloodlightActivityGroupId()
  {
    return $this->floodlightActivityGroupId;
  }
  
  public function setFloodlightActivityGroupName($floodlightActivityGroupName)
  {
    $this->floodlightActivityGroupName = $floodlightActivityGroupName;
  }
  
  public function getFloodlightActivityGroupName()
  {
    return $this->floodlightActivityGroupName;
  }
  
  public function setFloodlightActivityGroupTagString($floodlightActivityGroupTagString)
  {
    $this->floodlightActivityGroupTagString = $floodlightActivityGroupTagString;
  }
  
  public function getFloodlightActivityGroupTagString()
  {
    return $this->floodlightActivityGroupTagString;
  }
  
  public function setFloodlightActivityGroupType($floodlightActivityGroupType)
  {
    $this->floodlightActivityGroupType = $floodlightActivityGroupType;
  }
  
  public function getFloodlightActivityGroupType()
  {
    return $this->floodlightActivityGroupType;
  }
  
  public function setFloodlightConfigurationId($floodlightConfigurationId)
  {
    $this->floodlightConfigurationId = $floodlightConfigurationId;
  }
  
  public function getFloodlightConfigurationId()
  {
    return $this->floodlightConfigurationId;
  }
  
  public function setFloodlightConfigurationIdDimensionValue(DimensionValue $floodlightConfigurationIdDimensionValue)
  {
    $this->floodlightConfigurationIdDimensionValue = $floodlightConfigurationIdDimensionValue;
  }
  
  public function getFloodlightConfigurationIdDimensionValue()
  {
    return $this->floodlightConfigurationIdDimensionValue;
  }
  
  public function setFloodlightTagType($floodlightTagType)
  {
    $this->floodlightTagType = $floodlightTagType;
  }
  
  public function getFloodlightTagType()
  {
    return $this->floodlightTagType;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIdDimensionValue(DimensionValue $idDimensionValue)
  {
    $this->idDimensionValue = $idDimensionValue;
  }
  
  public function getIdDimensionValue()
  {
    return $this->idDimensionValue;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotes($notes)
  {
    $this->notes = $notes;
  }
  
  public function getNotes()
  {
    return $this->notes;
  }
  
  public function setPublisherTags($publisherTags)
  {
    $this->publisherTags = $publisherTags;
  }
  
  public function getPublisherTags()
  {
    return $this->publisherTags;
  }
  
  public function setSecure($secure)
  {
    $this->secure = $secure;
  }
  
  public function getSecure()
  {
    return $this->secure;
  }
  
  public function setSslCompliant($sslCompliant)
  {
    $this->sslCompliant = $sslCompliant;
  }
  
  public function getSslCompliant()
  {
    return $this->sslCompliant;
  }
  
  public function setSslRequired($sslRequired)
  {
    $this->sslRequired = $sslRequired;
  }
  
  public function getSslRequired()
  {
    return $this->sslRequired;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setSubaccountId($subaccountId)
  {
    $this->subaccountId = $subaccountId;
  }
  
  public function getSubaccountId()
  {
    return $this->subaccountId;
  }
  
  public function setTagFormat($tagFormat)
  {
    $this->tagFormat = $tagFormat;
  }
  
  public function getTagFormat()
  {
    return $this->tagFormat;
  }
  
  public function setTagString($tagString)
  {
    $this->tagString = $tagString;
  }
  
  public function getTagString()
  {
    return $this->tagString;
  }
  
  public function setUserDefinedVariableTypes($userDefinedVariableTypes)
  {
    $this->userDefinedVariableTypes = $userDefinedVariableTypes;
  }
  
  public function getUserDefinedVariableTypes()
  {
    return $this->userDefinedVariableTypes;
  }
}


class_alias(FloodlightActivity::class, 'Google_Service_Dfareporting_FloodlightActivity');
