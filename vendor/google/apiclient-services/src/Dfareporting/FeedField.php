<?php


namespace Google\Service\Dfareporting;

class FeedField extends \Google\Model
{
  
  public const TYPE_TYPE_UNKNOWN = 'TYPE_UNKNOWN';
  
  public const TYPE_STRING = 'STRING';
  
  public const TYPE_LONG = 'LONG';
  
  public const TYPE_GPA_SERVED_IMAGE_URL = 'GPA_SERVED_IMAGE_URL';
  
  public const TYPE_GPA_SERVED_ASSET_URL = 'GPA_SERVED_ASSET_URL';
  
  public const TYPE_COUNTRY_CODE_ISO = 'COUNTRY_CODE_ISO';
  
  public const TYPE_FLOAT = 'FLOAT';
  
  public const TYPE_CM360_KEYWORD = 'CM360_KEYWORD';
  
  public const TYPE_CM360_SITE_ID = 'CM360_SITE_ID';
  
  public const TYPE_BOOL = 'BOOL';
  
  public const TYPE_EXIT_URL = 'EXIT_URL';
  
  public const TYPE_DATETIME = 'DATETIME';
  
  public const TYPE_CM360_CREATIVE_ID = 'CM360_CREATIVE_ID';
  
  public const TYPE_CM360_PLACEMENT_ID = 'CM360_PLACEMENT_ID';
  
  public const TYPE_CM360_AD_ID = 'CM360_AD_ID';
  
  public const TYPE_CM360_ADVERTISER_ID = 'CM360_ADVERTISER_ID';
  
  public const TYPE_CM360_CAMPAIGN_ID = 'CM360_CAMPAIGN_ID';
  
  public const TYPE_CITY = 'CITY';
  
  public const TYPE_REGION = 'REGION';
  
  public const TYPE_POSTAL_CODE = 'POSTAL_CODE';
  
  public const TYPE_METRO = 'METRO';
  
  public const TYPE_CUSTOM_VALUE = 'CUSTOM_VALUE';
  
  public const TYPE_REMARKETING_VALUE = 'REMARKETING_VALUE';
  
  public const TYPE_GEO_CANONICAL = 'GEO_CANONICAL';
  
  public const TYPE_WEIGHT = 'WEIGHT';
  
  public const TYPE_STRING_LIST = 'STRING_LIST';
  
  public const TYPE_CREATIVE_DIMENSION = 'CREATIVE_DIMENSION';
  
  public const TYPE_USERLIST_ID = 'USERLIST_ID';
  
  public const TYPE_ASSET_LIBRARY_DIRECTORY_HANDLE = 'ASSET_LIBRARY_DIRECTORY_HANDLE';
  
  public const TYPE_ASSET_LIBRARY_VIDEO_HANDLE = 'ASSET_LIBRARY_VIDEO_HANDLE';
  
  public const TYPE_ASSET_LIBRARY_HANDLE = 'ASSET_LIBRARY_HANDLE';
  
  public const TYPE_THIRD_PARTY_SERVED_URL = 'THIRD_PARTY_SERVED_URL';
  
  public const TYPE_CM360_DYNAMIC_TARGETING_KEY = 'CM360_DYNAMIC_TARGETING_KEY';
  
  public const TYPE_DV360_LINE_ITEM_ID = 'DV360_LINE_ITEM_ID';
  
  public $defaultValue;
  
  public $filterable;
  
  public $id;
  
  public $name;
  
  public $renderable;
  
  public $required;
  
  public $type;

  
  public function setDefaultValue($defaultValue)
  {
    $this->defaultValue = $defaultValue;
  }
  
  public function getDefaultValue()
  {
    return $this->defaultValue;
  }
  
  public function setFilterable($filterable)
  {
    $this->filterable = $filterable;
  }
  
  public function getFilterable()
  {
    return $this->filterable;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRenderable($renderable)
  {
    $this->renderable = $renderable;
  }
  
  public function getRenderable()
  {
    return $this->renderable;
  }
  
  public function setRequired($required)
  {
    $this->required = $required;
  }
  
  public function getRequired()
  {
    return $this->required;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(FeedField::class, 'Google_Service_Dfareporting_FeedField');
