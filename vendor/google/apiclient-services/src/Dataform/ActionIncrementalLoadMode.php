<?php


namespace Google\Service\Dataform;

class ActionIncrementalLoadMode extends \Google\Model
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


class_alias(ActionIncrementalLoadMode::class, 'Google_Service_Dataform_ActionIncrementalLoadMode');
