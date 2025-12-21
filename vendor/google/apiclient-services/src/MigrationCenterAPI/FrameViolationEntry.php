<?php


namespace Google\Service\MigrationCenterAPI;

class FrameViolationEntry extends \Google\Model
{
  
  public $field;
  
  public $violation;

  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
  
  public function setViolation($violation)
  {
    $this->violation = $violation;
  }
  
  public function getViolation()
  {
    return $this->violation;
  }
}


class_alias(FrameViolationEntry::class, 'Google_Service_MigrationCenterAPI_FrameViolationEntry');
