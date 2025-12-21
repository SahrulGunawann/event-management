<?php


namespace Google\Service\SecurityCommandCenter;

class CustomModuleValidationError extends \Google\Model
{
  
  public $description;
  protected $endType = Position::class;
  protected $endDataType = '';
  
  public $fieldPath;
  protected $startType = Position::class;
  protected $startDataType = '';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEnd(Position $end)
  {
    $this->end = $end;
  }
  
  public function getEnd()
  {
    return $this->end;
  }
  
  public function setFieldPath($fieldPath)
  {
    $this->fieldPath = $fieldPath;
  }
  
  public function getFieldPath()
  {
    return $this->fieldPath;
  }
  
  public function setStart(Position $start)
  {
    $this->start = $start;
  }
  
  public function getStart()
  {
    return $this->start;
  }
}


class_alias(CustomModuleValidationError::class, 'Google_Service_SecurityCommandCenter_CustomModuleValidationError');
