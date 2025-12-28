<?php


namespace Google\Service\Monitoring;

class BooleanTest extends \Google\Model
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


class_alias(BooleanTest::class, 'Google_Service_Monitoring_BooleanTest');
