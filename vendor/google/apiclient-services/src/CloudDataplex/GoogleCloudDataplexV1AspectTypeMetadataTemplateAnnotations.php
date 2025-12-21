<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1AspectTypeMetadataTemplateAnnotations extends \Google\Collection
{
  protected $collection_key = 'stringValues';
  
  public $deprecated;
  
  public $description;
  
  public $displayName;
  
  public $displayOrder;
  
  public $stringType;
  
  public $stringValues;

  
  public function setDeprecated($deprecated)
  {
    $this->deprecated = $deprecated;
  }
  
  public function getDeprecated()
  {
    return $this->deprecated;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDisplayOrder($displayOrder)
  {
    $this->displayOrder = $displayOrder;
  }
  
  public function getDisplayOrder()
  {
    return $this->displayOrder;
  }
  
  public function setStringType($stringType)
  {
    $this->stringType = $stringType;
  }
  
  public function getStringType()
  {
    return $this->stringType;
  }
  
  public function setStringValues($stringValues)
  {
    $this->stringValues = $stringValues;
  }
  
  public function getStringValues()
  {
    return $this->stringValues;
  }
}


class_alias(GoogleCloudDataplexV1AspectTypeMetadataTemplateAnnotations::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1AspectTypeMetadataTemplateAnnotations');
