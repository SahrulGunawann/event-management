<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2InfoTypeCategory extends \Google\Model
{
  
  public const INDUSTRY_CATEGORY_INDUSTRY_UNSPECIFIED = 'INDUSTRY_UNSPECIFIED';
  
  public const INDUSTRY_CATEGORY_FINANCE = 'FINANCE';
  
  public const INDUSTRY_CATEGORY_HEALTH = 'HEALTH';
  
  public const INDUSTRY_CATEGORY_TELECOMMUNICATIONS = 'TELECOMMUNICATIONS';
  
  public const LOCATION_CATEGORY_LOCATION_UNSPECIFIED = 'LOCATION_UNSPECIFIED';
  
  public const LOCATION_CATEGORY_GLOBAL = 'GLOBAL';
  
  public const LOCATION_CATEGORY_ARGENTINA = 'ARGENTINA';
  
  public const LOCATION_CATEGORY_ARMENIA = 'ARMENIA';
  
  public const LOCATION_CATEGORY_AUSTRALIA = 'AUSTRALIA';
  
  public const LOCATION_CATEGORY_AUSTRIA = 'AUSTRIA';
  
  public const LOCATION_CATEGORY_AZERBAIJAN = 'AZERBAIJAN';
  
  public const LOCATION_CATEGORY_BELARUS = 'BELARUS';
  
  public const LOCATION_CATEGORY_BELGIUM = 'BELGIUM';
  
  public const LOCATION_CATEGORY_BRAZIL = 'BRAZIL';
  
  public const LOCATION_CATEGORY_CANADA = 'CANADA';
  
  public const LOCATION_CATEGORY_CHILE = 'CHILE';
  
  public const LOCATION_CATEGORY_CHINA = 'CHINA';
  
  public const LOCATION_CATEGORY_COLOMBIA = 'COLOMBIA';
  
  public const LOCATION_CATEGORY_CROATIA = 'CROATIA';
  
  public const LOCATION_CATEGORY_CZECHIA = 'CZECHIA';
  
  public const LOCATION_CATEGORY_DENMARK = 'DENMARK';
  
  public const LOCATION_CATEGORY_FRANCE = 'FRANCE';
  
  public const LOCATION_CATEGORY_FINLAND = 'FINLAND';
  
  public const LOCATION_CATEGORY_GERMANY = 'GERMANY';
  
  public const LOCATION_CATEGORY_HONG_KONG = 'HONG_KONG';
  
  public const LOCATION_CATEGORY_INDIA = 'INDIA';
  
  public const LOCATION_CATEGORY_INDONESIA = 'INDONESIA';
  
  public const LOCATION_CATEGORY_IRELAND = 'IRELAND';
  
  public const LOCATION_CATEGORY_ISRAEL = 'ISRAEL';
  
  public const LOCATION_CATEGORY_ITALY = 'ITALY';
  
  public const LOCATION_CATEGORY_JAPAN = 'JAPAN';
  
  public const LOCATION_CATEGORY_KAZAKHSTAN = 'KAZAKHSTAN';
  
  public const LOCATION_CATEGORY_KOREA = 'KOREA';
  
  public const LOCATION_CATEGORY_MEXICO = 'MEXICO';
  
  public const LOCATION_CATEGORY_THE_NETHERLANDS = 'THE_NETHERLANDS';
  
  public const LOCATION_CATEGORY_NEW_ZEALAND = 'NEW_ZEALAND';
  
  public const LOCATION_CATEGORY_NORWAY = 'NORWAY';
  
  public const LOCATION_CATEGORY_PARAGUAY = 'PARAGUAY';
  
  public const LOCATION_CATEGORY_PERU = 'PERU';
  
  public const LOCATION_CATEGORY_POLAND = 'POLAND';
  
  public const LOCATION_CATEGORY_PORTUGAL = 'PORTUGAL';
  
  public const LOCATION_CATEGORY_RUSSIA = 'RUSSIA';
  
  public const LOCATION_CATEGORY_SINGAPORE = 'SINGAPORE';
  
  public const LOCATION_CATEGORY_SOUTH_AFRICA = 'SOUTH_AFRICA';
  
  public const LOCATION_CATEGORY_SPAIN = 'SPAIN';
  
  public const LOCATION_CATEGORY_SWEDEN = 'SWEDEN';
  
  public const LOCATION_CATEGORY_SWITZERLAND = 'SWITZERLAND';
  
  public const LOCATION_CATEGORY_TAIWAN = 'TAIWAN';
  
  public const LOCATION_CATEGORY_THAILAND = 'THAILAND';
  
  public const LOCATION_CATEGORY_TURKEY = 'TURKEY';
  
  public const LOCATION_CATEGORY_UKRAINE = 'UKRAINE';
  
  public const LOCATION_CATEGORY_UNITED_KINGDOM = 'UNITED_KINGDOM';
  
  public const LOCATION_CATEGORY_UNITED_STATES = 'UNITED_STATES';
  
  public const LOCATION_CATEGORY_URUGUAY = 'URUGUAY';
  
  public const LOCATION_CATEGORY_UZBEKISTAN = 'UZBEKISTAN';
  
  public const LOCATION_CATEGORY_VENEZUELA = 'VENEZUELA';
  
  public const LOCATION_CATEGORY_INTERNAL = 'INTERNAL';
  
  public const TYPE_CATEGORY_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_CATEGORY_PII = 'PII';
  
  public const TYPE_CATEGORY_SPII = 'SPII';
  
  public const TYPE_CATEGORY_DEMOGRAPHIC = 'DEMOGRAPHIC';
  
  public const TYPE_CATEGORY_CREDENTIAL = 'CREDENTIAL';
  
  public const TYPE_CATEGORY_GOVERNMENT_ID = 'GOVERNMENT_ID';
  
  public const TYPE_CATEGORY_DOCUMENT = 'DOCUMENT';
  
  public const TYPE_CATEGORY_CONTEXTUAL_INFORMATION = 'CONTEXTUAL_INFORMATION';
  
  public const TYPE_CATEGORY_CUSTOM = 'CUSTOM';
  
  public $industryCategory;
  
  public $locationCategory;
  
  public $typeCategory;

  
  public function setIndustryCategory($industryCategory)
  {
    $this->industryCategory = $industryCategory;
  }
  
  public function getIndustryCategory()
  {
    return $this->industryCategory;
  }
  
  public function setLocationCategory($locationCategory)
  {
    $this->locationCategory = $locationCategory;
  }
  
  public function getLocationCategory()
  {
    return $this->locationCategory;
  }
  
  public function setTypeCategory($typeCategory)
  {
    $this->typeCategory = $typeCategory;
  }
  
  public function getTypeCategory()
  {
    return $this->typeCategory;
  }
}


class_alias(GooglePrivacyDlpV2InfoTypeCategory::class, 'Google_Service_DLP_GooglePrivacyDlpV2InfoTypeCategory');
