<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1AspectTypeMetadataTemplateEnumValue extends \Google\Model
{
  
  public $deprecated;
  
  public $index;
  
  public $name;

  
  public function setDeprecated($deprecated)
  {
    $this->deprecated = $deprecated;
  }
  
  public function getDeprecated()
  {
    return $this->deprecated;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudDataplexV1AspectTypeMetadataTemplateEnumValue::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1AspectTypeMetadataTemplateEnumValue');
