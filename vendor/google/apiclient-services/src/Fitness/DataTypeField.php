<?php


namespace Google\Service\Fitness;

class DataTypeField extends \Google\Model
{
  public const FORMAT_integer = 'integer';
  public const FORMAT_floatPoint = 'floatPoint';
  public const FORMAT_string = 'string';
  public const FORMAT_map = 'map';
  public const FORMAT_integerList = 'integerList';
  public const FORMAT_floatList = 'floatList';
  public const FORMAT_blob = 'blob';
  
  public $format;
  
  public $name;
  
  public $optional;

  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOptional($optional)
  {
    $this->optional = $optional;
  }
  
  public function getOptional()
  {
    return $this->optional;
  }
}


class_alias(DataTypeField::class, 'Google_Service_Fitness_DataTypeField');
