<?php


namespace Google\Service\MyBusinessBusinessInformation;

class AttributeMetadata extends \Google\Collection
{
  
  public const VALUE_TYPE_ATTRIBUTE_VALUE_TYPE_UNSPECIFIED = 'ATTRIBUTE_VALUE_TYPE_UNSPECIFIED';
  
  public const VALUE_TYPE_BOOL = 'BOOL';
  
  public const VALUE_TYPE_ENUM = 'ENUM';
  
  public const VALUE_TYPE_URL = 'URL';
  
  public const VALUE_TYPE_REPEATED_ENUM = 'REPEATED_ENUM';
  protected $collection_key = 'valueMetadata';
  
  public $deprecated;
  
  public $displayName;
  
  public $groupDisplayName;
  
  public $parent;
  
  public $repeatable;
  protected $valueMetadataType = AttributeValueMetadata::class;
  protected $valueMetadataDataType = 'array';
  
  public $valueType;

  
  public function setDeprecated($deprecated)
  {
    $this->deprecated = $deprecated;
  }
  
  public function getDeprecated()
  {
    return $this->deprecated;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setGroupDisplayName($groupDisplayName)
  {
    $this->groupDisplayName = $groupDisplayName;
  }
  
  public function getGroupDisplayName()
  {
    return $this->groupDisplayName;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setRepeatable($repeatable)
  {
    $this->repeatable = $repeatable;
  }
  
  public function getRepeatable()
  {
    return $this->repeatable;
  }
  
  public function setValueMetadata($valueMetadata)
  {
    $this->valueMetadata = $valueMetadata;
  }
  
  public function getValueMetadata()
  {
    return $this->valueMetadata;
  }
  
  public function setValueType($valueType)
  {
    $this->valueType = $valueType;
  }
  
  public function getValueType()
  {
    return $this->valueType;
  }
}


class_alias(AttributeMetadata::class, 'Google_Service_MyBusinessBusinessInformation_AttributeMetadata');
