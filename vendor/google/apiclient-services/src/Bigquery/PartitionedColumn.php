<?php


namespace Google\Service\Bigquery;

class PartitionedColumn extends \Google\Model
{
  
  public $field;

  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
}


class_alias(PartitionedColumn::class, 'Google_Service_Bigquery_PartitionedColumn');
