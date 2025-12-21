<?php


namespace Google\Service\DriveActivity;

class SelectionList extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $valuesType = Selection::class;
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


class_alias(SelectionList::class, 'Google_Service_DriveActivity_SelectionList');
