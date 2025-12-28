<?php


namespace Google\Service\Area120Tables;

class BatchUpdateRowsResponse extends \Google\Collection
{
  protected $collection_key = 'rows';
  protected $rowsType = Row::class;
  protected $rowsDataType = 'array';

  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
}


class_alias(BatchUpdateRowsResponse::class, 'Google_Service_Area120Tables_BatchUpdateRowsResponse');
