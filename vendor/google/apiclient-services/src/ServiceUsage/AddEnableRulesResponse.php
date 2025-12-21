<?php


namespace Google\Service\ServiceUsage;

class AddEnableRulesResponse extends \Google\Collection
{
  protected $collection_key = 'addedValues';
  
  public $addedValues;
  
  public $parent;

  
  public function setAddedValues($addedValues)
  {
    $this->addedValues = $addedValues;
  }
  
  public function getAddedValues()
  {
    return $this->addedValues;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
}


class_alias(AddEnableRulesResponse::class, 'Google_Service_ServiceUsage_AddEnableRulesResponse');
