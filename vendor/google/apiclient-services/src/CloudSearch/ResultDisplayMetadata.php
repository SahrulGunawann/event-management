<?php


namespace Google\Service\CloudSearch;

class ResultDisplayMetadata extends \Google\Collection
{
  protected $collection_key = 'metalines';
  protected $metalinesType = ResultDisplayLine::class;
  protected $metalinesDataType = 'array';
  
  public $objectTypeLabel;

  
  public function setMetalines($metalines)
  {
    $this->metalines = $metalines;
  }
  
  public function getMetalines()
  {
    return $this->metalines;
  }
  
  public function setObjectTypeLabel($objectTypeLabel)
  {
    $this->objectTypeLabel = $objectTypeLabel;
  }
  
  public function getObjectTypeLabel()
  {
    return $this->objectTypeLabel;
  }
}


class_alias(ResultDisplayMetadata::class, 'Google_Service_CloudSearch_ResultDisplayMetadata');
