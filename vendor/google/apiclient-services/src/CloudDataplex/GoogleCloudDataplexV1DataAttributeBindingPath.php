<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataAttributeBindingPath extends \Google\Collection
{
  protected $collection_key = 'attributes';
  
  public $attributes;
  
  public $name;

  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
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


class_alias(GoogleCloudDataplexV1DataAttributeBindingPath::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataAttributeBindingPath');
