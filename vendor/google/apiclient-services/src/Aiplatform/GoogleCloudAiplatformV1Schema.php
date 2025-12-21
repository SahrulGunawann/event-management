<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Schema extends \Google\Collection
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_STRING = 'STRING';
  
  public const TYPE_NUMBER = 'NUMBER';
  
  public const TYPE_INTEGER = 'INTEGER';
  
  public const TYPE_BOOLEAN = 'BOOLEAN';
  
  public const TYPE_ARRAY = 'ARRAY';
  
  public const TYPE_OBJECT = 'OBJECT';
  
  public const TYPE_NULL = 'NULL';
  protected $collection_key = 'required';
  
  public $additionalProperties;
  protected $anyOfType = GoogleCloudAiplatformV1Schema::class;
  protected $anyOfDataType = 'array';
  
  public $default;
  protected $defsType = GoogleCloudAiplatformV1Schema::class;
  protected $defsDataType = 'map';
  
  public $description;
  
  public $enum;
  
  public $example;
  
  public $format;
  protected $itemsType = GoogleCloudAiplatformV1Schema::class;
  protected $itemsDataType = '';
  
  public $maxItems;
  
  public $maxLength;
  
  public $maxProperties;
  
  public $maximum;
  
  public $minItems;
  
  public $minLength;
  
  public $minProperties;
  
  public $minimum;
  
  public $nullable;
  
  public $pattern;
  protected $propertiesType = GoogleCloudAiplatformV1Schema::class;
  protected $propertiesDataType = 'map';
  
  public $propertyOrdering;
  
  public $ref;
  
  public $required;
  
  public $title;
  
  public $type;

  
  public function setAdditionalProperties($additionalProperties)
  {
    $this->additionalProperties = $additionalProperties;
  }
  
  public function getAdditionalProperties()
  {
    return $this->additionalProperties;
  }
  
  public function setAnyOf($anyOf)
  {
    $this->anyOf = $anyOf;
  }
  
  public function getAnyOf()
  {
    return $this->anyOf;
  }
  
  public function setDefault($default)
  {
    $this->default = $default;
  }
  
  public function getDefault()
  {
    return $this->default;
  }
  
  public function setDefs($defs)
  {
    $this->defs = $defs;
  }
  
  public function getDefs()
  {
    return $this->defs;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEnum($enum)
  {
    $this->enum = $enum;
  }
  
  public function getEnum()
  {
    return $this->enum;
  }
  
  public function setExample($example)
  {
    $this->example = $example;
  }
  
  public function getExample()
  {
    return $this->example;
  }
  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setItems(GoogleCloudAiplatformV1Schema $items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setMaxItems($maxItems)
  {
    $this->maxItems = $maxItems;
  }
  
  public function getMaxItems()
  {
    return $this->maxItems;
  }
  
  public function setMaxLength($maxLength)
  {
    $this->maxLength = $maxLength;
  }
  
  public function getMaxLength()
  {
    return $this->maxLength;
  }
  
  public function setMaxProperties($maxProperties)
  {
    $this->maxProperties = $maxProperties;
  }
  
  public function getMaxProperties()
  {
    return $this->maxProperties;
  }
  public function setMaximum($maximum)
  {
    $this->maximum = $maximum;
  }
  public function getMaximum()
  {
    return $this->maximum;
  }
  
  public function setMinItems($minItems)
  {
    $this->minItems = $minItems;
  }
  
  public function getMinItems()
  {
    return $this->minItems;
  }
  
  public function setMinLength($minLength)
  {
    $this->minLength = $minLength;
  }
  
  public function getMinLength()
  {
    return $this->minLength;
  }
  
  public function setMinProperties($minProperties)
  {
    $this->minProperties = $minProperties;
  }
  
  public function getMinProperties()
  {
    return $this->minProperties;
  }
  public function setMinimum($minimum)
  {
    $this->minimum = $minimum;
  }
  public function getMinimum()
  {
    return $this->minimum;
  }
  
  public function setNullable($nullable)
  {
    $this->nullable = $nullable;
  }
  
  public function getNullable()
  {
    return $this->nullable;
  }
  
  public function setPattern($pattern)
  {
    $this->pattern = $pattern;
  }
  
  public function getPattern()
  {
    return $this->pattern;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setPropertyOrdering($propertyOrdering)
  {
    $this->propertyOrdering = $propertyOrdering;
  }
  
  public function getPropertyOrdering()
  {
    return $this->propertyOrdering;
  }
  
  public function setRef($ref)
  {
    $this->ref = $ref;
  }
  
  public function getRef()
  {
    return $this->ref;
  }
  
  public function setRequired($required)
  {
    $this->required = $required;
  }
  
  public function getRequired()
  {
    return $this->required;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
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


class_alias(GoogleCloudAiplatformV1Schema::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Schema');
