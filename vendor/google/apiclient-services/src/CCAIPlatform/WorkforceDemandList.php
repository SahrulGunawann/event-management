<?php


namespace Google\Service\CCAIPlatform;

class WorkforceDemandList extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $valuesType = WorkforceDemand::class;
  protected $valuesDataType = 'array';

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(WorkforceDemandList::class, 'Google_Service_CCAIPlatform_WorkforceDemandList');
