<?php


namespace Google\Service\Css;

class CssProduct extends \Google\Collection
{
  protected $collection_key = 'customAttributes';
  protected $attributesType = Attributes::class;
  protected $attributesDataType = '';
  
  public $contentLanguage;
  protected $cssProductStatusType = CssProductStatus::class;
  protected $cssProductStatusDataType = '';
  protected $customAttributesType = CustomAttribute::class;
  protected $customAttributesDataType = 'array';
  
  public $feedLabel;
  
  public $name;
  
  public $rawProvidedId;

  
  public function setAttributes(Attributes $attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setContentLanguage($contentLanguage)
  {
    $this->contentLanguage = $contentLanguage;
  }
  
  public function getContentLanguage()
  {
    return $this->contentLanguage;
  }
  
  public function setCssProductStatus(CssProductStatus $cssProductStatus)
  {
    $this->cssProductStatus = $cssProductStatus;
  }
  
  public function getCssProductStatus()
  {
    return $this->cssProductStatus;
  }
  
  public function setCustomAttributes($customAttributes)
  {
    $this->customAttributes = $customAttributes;
  }
  
  public function getCustomAttributes()
  {
    return $this->customAttributes;
  }
  
  public function setFeedLabel($feedLabel)
  {
    $this->feedLabel = $feedLabel;
  }
  
  public function getFeedLabel()
  {
    return $this->feedLabel;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRawProvidedId($rawProvidedId)
  {
    $this->rawProvidedId = $rawProvidedId;
  }
  
  public function getRawProvidedId()
  {
    return $this->rawProvidedId;
  }
}


class_alias(CssProduct::class, 'Google_Service_Css_CssProduct');
