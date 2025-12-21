<?php


namespace Google\Service\Spanner;

class Mod extends \Google\Collection
{
  protected $collection_key = 'oldValues';
  protected $keysType = ModValue::class;
  protected $keysDataType = 'array';
  protected $newValuesType = ModValue::class;
  protected $newValuesDataType = 'array';
  protected $oldValuesType = ModValue::class;
  protected $oldValuesDataType = 'array';

  
  public function setKeys($keys)
  {
    $this->keys = $keys;
  }
  
  public function getKeys()
  {
    return $this->keys;
  }
  
  public function setNewValues($newValues)
  {
    $this->newValues = $newValues;
  }
  
  public function getNewValues()
  {
    return $this->newValues;
  }
  
  public function setOldValues($oldValues)
  {
    $this->oldValues = $oldValues;
  }
  
  public function getOldValues()
  {
    return $this->oldValues;
  }
}


class_alias(Mod::class, 'Google_Service_Spanner_Mod');
