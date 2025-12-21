<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ScannedDataIncrementalField extends \Google\Model
{
  
  public $end;
  
  public $field;
  
  public $start;

  
  public function setEnd($end)
  {
    $this->end = $end;
  }
  
  public function getEnd()
  {
    return $this->end;
  }
  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
  
  public function setStart($start)
  {
    $this->start = $start;
  }
  
  public function getStart()
  {
    return $this->start;
  }
}


class_alias(GoogleCloudDataplexV1ScannedDataIncrementalField::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ScannedDataIncrementalField');
