<?php


namespace Google\Service\CloudRun;

class ConfigMapVolumeSource extends \Google\Collection
{
  protected $collection_key = 'items';
  
  public $defaultMode;
  protected $itemsType = KeyToPath::class;
  protected $itemsDataType = 'array';
  
  public $name;
  
  public $optional;

  
  public function setDefaultMode($defaultMode)
  {
    $this->defaultMode = $defaultMode;
  }
  
  public function getDefaultMode()
  {
    return $this->defaultMode;
  }
  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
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


class_alias(ConfigMapVolumeSource::class, 'Google_Service_CloudRun_ConfigMapVolumeSource');
