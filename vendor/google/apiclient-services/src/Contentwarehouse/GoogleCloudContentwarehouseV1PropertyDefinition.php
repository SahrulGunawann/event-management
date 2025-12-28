<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1PropertyDefinition extends \Google\Collection
{
  
  public const RETRIEVAL_IMPORTANCE_RETRIEVAL_IMPORTANCE_UNSPECIFIED = 'RETRIEVAL_IMPORTANCE_UNSPECIFIED';
  
  public const RETRIEVAL_IMPORTANCE_HIGHEST = 'HIGHEST';
  
  public const RETRIEVAL_IMPORTANCE_HIGHER = 'HIGHER';
  
  public const RETRIEVAL_IMPORTANCE_HIGH = 'HIGH';
  
  public const RETRIEVAL_IMPORTANCE_MEDIUM = 'MEDIUM';
  
  public const RETRIEVAL_IMPORTANCE_LOW = 'LOW';
  
  public const RETRIEVAL_IMPORTANCE_LOWEST = 'LOWEST';
  protected $collection_key = 'schemaSources';
  protected $dateTimeTypeOptionsType = GoogleCloudContentwarehouseV1DateTimeTypeOptions::class;
  protected $dateTimeTypeOptionsDataType = '';
  
  public $displayName;
  protected $enumTypeOptionsType = GoogleCloudContentwarehouseV1EnumTypeOptions::class;
  protected $enumTypeOptionsDataType = '';
  protected $floatTypeOptionsType = GoogleCloudContentwarehouseV1FloatTypeOptions::class;
  protected $floatTypeOptionsDataType = '';
  protected $integerTypeOptionsType = GoogleCloudContentwarehouseV1IntegerTypeOptions::class;
  protected $integerTypeOptionsDataType = '';
  
  public $isFilterable;
  
  public $isMetadata;
  
  public $isRepeatable;
  
  public $isRequired;
  
  public $isSearchable;
  protected $mapTypeOptionsType = GoogleCloudContentwarehouseV1MapTypeOptions::class;
  protected $mapTypeOptionsDataType = '';
  
  public $name;
  protected $propertyTypeOptionsType = GoogleCloudContentwarehouseV1PropertyTypeOptions::class;
  protected $propertyTypeOptionsDataType = '';
  
  public $retrievalImportance;
  protected $schemaSourcesType = GoogleCloudContentwarehouseV1PropertyDefinitionSchemaSource::class;
  protected $schemaSourcesDataType = 'array';
  protected $textTypeOptionsType = GoogleCloudContentwarehouseV1TextTypeOptions::class;
  protected $textTypeOptionsDataType = '';
  protected $timestampTypeOptionsType = GoogleCloudContentwarehouseV1TimestampTypeOptions::class;
  protected $timestampTypeOptionsDataType = '';

  
  public function setDateTimeTypeOptions(GoogleCloudContentwarehouseV1DateTimeTypeOptions $dateTimeTypeOptions)
  {
    $this->dateTimeTypeOptions = $dateTimeTypeOptions;
  }
  
  public function getDateTimeTypeOptions()
  {
    return $this->dateTimeTypeOptions;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnumTypeOptions(GoogleCloudContentwarehouseV1EnumTypeOptions $enumTypeOptions)
  {
    $this->enumTypeOptions = $enumTypeOptions;
  }
  
  public function getEnumTypeOptions()
  {
    return $this->enumTypeOptions;
  }
  
  public function setFloatTypeOptions(GoogleCloudContentwarehouseV1FloatTypeOptions $floatTypeOptions)
  {
    $this->floatTypeOptions = $floatTypeOptions;
  }
  
  public function getFloatTypeOptions()
  {
    return $this->floatTypeOptions;
  }
  
  public function setIntegerTypeOptions(GoogleCloudContentwarehouseV1IntegerTypeOptions $integerTypeOptions)
  {
    $this->integerTypeOptions = $integerTypeOptions;
  }
  
  public function getIntegerTypeOptions()
  {
    return $this->integerTypeOptions;
  }
  
  public function setIsFilterable($isFilterable)
  {
    $this->isFilterable = $isFilterable;
  }
  
  public function getIsFilterable()
  {
    return $this->isFilterable;
  }
  
  public function setIsMetadata($isMetadata)
  {
    $this->isMetadata = $isMetadata;
  }
  
  public function getIsMetadata()
  {
    return $this->isMetadata;
  }
  
  public function setIsRepeatable($isRepeatable)
  {
    $this->isRepeatable = $isRepeatable;
  }
  
  public function getIsRepeatable()
  {
    return $this->isRepeatable;
  }
  
  public function setIsRequired($isRequired)
  {
    $this->isRequired = $isRequired;
  }
  
  public function getIsRequired()
  {
    return $this->isRequired;
  }
  
  public function setIsSearchable($isSearchable)
  {
    $this->isSearchable = $isSearchable;
  }
  
  public function getIsSearchable()
  {
    return $this->isSearchable;
  }
  
  public function setMapTypeOptions(GoogleCloudContentwarehouseV1MapTypeOptions $mapTypeOptions)
  {
    $this->mapTypeOptions = $mapTypeOptions;
  }
  
  public function getMapTypeOptions()
  {
    return $this->mapTypeOptions;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPropertyTypeOptions(GoogleCloudContentwarehouseV1PropertyTypeOptions $propertyTypeOptions)
  {
    $this->propertyTypeOptions = $propertyTypeOptions;
  }
  
  public function getPropertyTypeOptions()
  {
    return $this->propertyTypeOptions;
  }
  
  public function setRetrievalImportance($retrievalImportance)
  {
    $this->retrievalImportance = $retrievalImportance;
  }
  
  public function getRetrievalImportance()
  {
    return $this->retrievalImportance;
  }
  
  public function setSchemaSources($schemaSources)
  {
    $this->schemaSources = $schemaSources;
  }
  
  public function getSchemaSources()
  {
    return $this->schemaSources;
  }
  
  public function setTextTypeOptions(GoogleCloudContentwarehouseV1TextTypeOptions $textTypeOptions)
  {
    $this->textTypeOptions = $textTypeOptions;
  }
  
  public function getTextTypeOptions()
  {
    return $this->textTypeOptions;
  }
  
  public function setTimestampTypeOptions(GoogleCloudContentwarehouseV1TimestampTypeOptions $timestampTypeOptions)
  {
    $this->timestampTypeOptions = $timestampTypeOptions;
  }
  
  public function getTimestampTypeOptions()
  {
    return $this->timestampTypeOptions;
  }
}


class_alias(GoogleCloudContentwarehouseV1PropertyDefinition::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1PropertyDefinition');
