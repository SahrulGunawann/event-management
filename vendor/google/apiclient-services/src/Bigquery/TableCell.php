<?php


namespace Google\Service\Bigquery;

class TableCell extends \Google\Model
{
  
  public $v;

  
  public function setV($v)
  {
    $this->v = $v;
  }
  
  public function getV()
  {
    return $this->v;
  }
}


class_alias(TableCell::class, 'Google_Service_Bigquery_TableCell');
