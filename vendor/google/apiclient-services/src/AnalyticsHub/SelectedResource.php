<?php


namespace Google\Service\AnalyticsHub;

class SelectedResource extends \Google\Model
{
  
  public $routine;
  
  public $table;

  
  public function setRoutine($routine)
  {
    $this->routine = $routine;
  }
  
  public function getRoutine()
  {
    return $this->routine;
  }
  
  public function setTable($table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
}


class_alias(SelectedResource::class, 'Google_Service_AnalyticsHub_SelectedResource');
