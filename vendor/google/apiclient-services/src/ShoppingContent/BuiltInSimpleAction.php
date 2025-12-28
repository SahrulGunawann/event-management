<?php


namespace Google\Service\ShoppingContent;

class BuiltInSimpleAction extends \Google\Model
{
  
  public const TYPE_BUILT_IN_SIMPLE_ACTION_TYPE_UNSPECIFIED = 'BUILT_IN_SIMPLE_ACTION_TYPE_UNSPECIFIED';
  
  public const TYPE_VERIFY_PHONE = 'VERIFY_PHONE';
  
  public const TYPE_CLAIM_WEBSITE = 'CLAIM_WEBSITE';
  
  public const TYPE_ADD_PRODUCTS = 'ADD_PRODUCTS';
  
  public const TYPE_ADD_CONTACT_INFO = 'ADD_CONTACT_INFO';
  
  public const TYPE_LINK_ADS_ACCOUNT = 'LINK_ADS_ACCOUNT';
  
  public const TYPE_ADD_BUSINESS_REGISTRATION_NUMBER = 'ADD_BUSINESS_REGISTRATION_NUMBER';
  
  public const TYPE_EDIT_ITEM_ATTRIBUTE = 'EDIT_ITEM_ATTRIBUTE';
  
  public const TYPE_FIX_ACCOUNT_ISSUE = 'FIX_ACCOUNT_ISSUE';
  
  public const TYPE_SHOW_ADDITIONAL_CONTENT = 'SHOW_ADDITIONAL_CONTENT';
  protected $additionalContentType = BuiltInSimpleActionAdditionalContent::class;
  protected $additionalContentDataType = '';
  
  public $attributeCode;
  
  public $type;

  
  public function setAdditionalContent(BuiltInSimpleActionAdditionalContent $additionalContent)
  {
    $this->additionalContent = $additionalContent;
  }
  
  public function getAdditionalContent()
  {
    return $this->additionalContent;
  }
  
  public function setAttributeCode($attributeCode)
  {
    $this->attributeCode = $attributeCode;
  }
  
  public function getAttributeCode()
  {
    return $this->attributeCode;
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


class_alias(BuiltInSimpleAction::class, 'Google_Service_ShoppingContent_BuiltInSimpleAction');
