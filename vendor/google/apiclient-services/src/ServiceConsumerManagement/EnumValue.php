<?php


namespace Google\Service\ServiceConsumerManagement;

class EnumValue extends \Google\Collection
{
  protected $collection_key = 'options';
  
  public $name;
  
  public $number;
  protected $optionsType = Option::class;
  protected $optionsDataType = 'array';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNumber($number)
  {
    $this->number = $number;
  }
  
  public function getNumber()
  {
    return $this->number;
  }
  
  public function setOptions($options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
}


class_alias(EnumValue::class, 'Google_Service_ServiceConsumerManagement_EnumValue');
