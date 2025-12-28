<?php


namespace Google\Service\Dataform;

class IncrementalLoadMode extends \Google\Model
{
  
  public $column;

  
  public function setColumn($column)
  {
    $this->column = $column;
  }
  
  public function getColumn()
  {
    return $this->column;
  }
}


class_alias(IncrementalLoadMode::class, 'Google_Service_Dataform_IncrementalLoadMode');
