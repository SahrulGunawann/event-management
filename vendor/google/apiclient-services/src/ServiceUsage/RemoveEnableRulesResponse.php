<?php


namespace Google\Service\ServiceUsage;

class RemoveEnableRulesResponse extends \Google\Collection
{
  protected $collection_key = 'removedValues';
  
  public $parent;
  
  public $removedValues;

  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setRemovedValues($removedValues)
  {
    $this->removedValues = $removedValues;
  }
  
  public function getRemovedValues()
  {
    return $this->removedValues;
  }
}


class_alias(RemoveEnableRulesResponse::class, 'Google_Service_ServiceUsage_RemoveEnableRulesResponse');
