<?php


namespace Google\Service\Css;

class CssProductInput extends \Google\Collection
{
  protected $collection_key = 'customAttributes';
  protected $attributesType = Attributes::class;
  protected $attributesDataType = '';
  
  public $contentLanguage;
  protected $customAttributesType = CustomAttribute::class;
  protected $customAttributesDataType = 'array';
  
  public $feedLabel;
  
  public $finalName;
  
  public $freshnessTime;
  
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
  
  public function setFinalName($finalName)
  {
    $this->finalName = $finalName;
  }
  
  public function getFinalName()
  {
    return $this->finalName;
  }
  
  public function setFreshnessTime($freshnessTime)
  {
    $this->freshnessTime = $freshnessTime;
  }
  
  public function getFreshnessTime()
  {
    return $this->freshnessTime;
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


class_alias(CssProductInput::class, 'Google_Service_Css_CssProductInput');
