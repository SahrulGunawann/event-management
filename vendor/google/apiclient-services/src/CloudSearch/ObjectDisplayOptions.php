<?php


namespace Google\Service\CloudSearch;

class ObjectDisplayOptions extends \Google\Collection
{
  protected $collection_key = 'metalines';
  protected $metalinesType = Metaline::class;
  protected $metalinesDataType = 'array';
  
  public $objectDisplayLabel;

  
  public function setMetalines($metalines)
  {
    $this->metalines = $metalines;
  }
  
  public function getMetalines()
  {
    return $this->metalines;
  }
  
  public function setObjectDisplayLabel($objectDisplayLabel)
  {
    $this->objectDisplayLabel = $objectDisplayLabel;
  }
  
  public function getObjectDisplayLabel()
  {
    return $this->objectDisplayLabel;
  }
}


class_alias(ObjectDisplayOptions::class, 'Google_Service_CloudSearch_ObjectDisplayOptions');
