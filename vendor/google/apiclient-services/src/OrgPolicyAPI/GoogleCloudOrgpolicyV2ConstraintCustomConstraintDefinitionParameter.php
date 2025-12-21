<?php


namespace Google\Service\OrgPolicyAPI;

class GoogleCloudOrgpolicyV2ConstraintCustomConstraintDefinitionParameter extends \Google\Model
{
  
  public const ITEM_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const ITEM_LIST = 'LIST';
  
  public const ITEM_STRING = 'STRING';
  
  public const ITEM_BOOLEAN = 'BOOLEAN';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_LIST = 'LIST';
  
  public const TYPE_STRING = 'STRING';
  
  public const TYPE_BOOLEAN = 'BOOLEAN';
  
  public $defaultValue;
  
  public $item;
  protected $metadataType = GoogleCloudOrgpolicyV2ConstraintCustomConstraintDefinitionParameterMetadata::class;
  protected $metadataDataType = '';
  
  public $type;
  
  public $validValuesExpr;

  
  public function setDefaultValue($defaultValue)
  {
    $this->defaultValue = $defaultValue;
  }
  
  public function getDefaultValue()
  {
    return $this->defaultValue;
  }
  
  public function setItem($item)
  {
    $this->item = $item;
  }
  
  public function getItem()
  {
    return $this->item;
  }
  
  public function setMetadata(GoogleCloudOrgpolicyV2ConstraintCustomConstraintDefinitionParameterMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setValidValuesExpr($validValuesExpr)
  {
    $this->validValuesExpr = $validValuesExpr;
  }
  
  public function getValidValuesExpr()
  {
    return $this->validValuesExpr;
  }
}


class_alias(GoogleCloudOrgpolicyV2ConstraintCustomConstraintDefinitionParameter::class, 'Google_Service_OrgPolicyAPI_GoogleCloudOrgpolicyV2ConstraintCustomConstraintDefinitionParameter');
