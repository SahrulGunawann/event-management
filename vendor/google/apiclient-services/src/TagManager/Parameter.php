<?php


namespace Google\Service\TagManager;

class Parameter extends \Google\Collection
{
  public const TYPE_typeUnspecified = 'typeUnspecified';
  
  public const TYPE_template = 'template';
  public const TYPE_integer = 'integer';
  public const TYPE_boolean = 'boolean';
  public const TYPE_list = 'list';
  public const TYPE_map = 'map';
  public const TYPE_triggerReference = 'triggerReference';
  public const TYPE_tagReference = 'tagReference';
  protected $collection_key = 'map';
  
  public $isWeakReference;
  
  public $key;
  protected $listType = Parameter::class;
  protected $listDataType = 'array';
  protected $mapType = Parameter::class;
  protected $mapDataType = 'array';
  
  public $type;
  
  public $value;

  
  public function setIsWeakReference($isWeakReference)
  {
    $this->isWeakReference = $isWeakReference;
  }
  
  public function getIsWeakReference()
  {
    return $this->isWeakReference;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setList($list)
  {
    $this->list = $list;
  }
  
  public function getList()
  {
    return $this->list;
  }
  
  public function setMap($map)
  {
    $this->map = $map;
  }
  
  public function getMap()
  {
    return $this->map;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(Parameter::class, 'Google_Service_TagManager_Parameter');
