<?php


namespace Google\Service\Bigquery;

class TableRow extends \Google\Collection
{
  protected $collection_key = 'f';
  protected $fType = TableCell::class;
  protected $fDataType = 'array';

  
  public function setF($f)
  {
    $this->f = $f;
  }
  
  public function getF()
  {
    return $this->f;
  }
}


class_alias(TableRow::class, 'Google_Service_Bigquery_TableRow');
