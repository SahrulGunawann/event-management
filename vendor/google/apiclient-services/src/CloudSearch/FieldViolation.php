<?php


namespace Google\Service\CloudSearch;

class FieldViolation extends \Google\Model
{
  
  public $description;
  
  public $field;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
}


class_alias(FieldViolation::class, 'Google_Service_CloudSearch_FieldViolation');
