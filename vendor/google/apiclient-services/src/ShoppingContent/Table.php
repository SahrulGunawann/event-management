<?php


namespace Google\Service\ShoppingContent;

class Table extends \Google\Collection
{
  protected $collection_key = 'rows';
  protected $columnHeadersType = Headers::class;
  protected $columnHeadersDataType = '';
  
  public $name;
  protected $rowHeadersType = Headers::class;
  protected $rowHeadersDataType = '';
  protected $rowsType = Row::class;
  protected $rowsDataType = 'array';

  
  public function setColumnHeaders(Headers $columnHeaders)
  {
    $this->columnHeaders = $columnHeaders;
  }
  
  public function getColumnHeaders()
  {
    return $this->columnHeaders;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRowHeaders(Headers $rowHeaders)
  {
    $this->rowHeaders = $rowHeaders;
  }
  
  public function getRowHeaders()
  {
    return $this->rowHeaders;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
}


class_alias(Table::class, 'Google_Service_ShoppingContent_Table');
