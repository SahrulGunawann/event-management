<?php


namespace Google\Service\SQLAdmin;

class QueryResult extends \Google\Collection
{
  protected $collection_key = 'rows';
  protected $columnsType = Column::class;
  protected $columnsDataType = 'array';
  
  public $message;
  
  public $partialResult;
  protected $rowsType = Row::class;
  protected $rowsDataType = 'array';
  protected $statusType = Status::class;
  protected $statusDataType = '';

  
  public function setColumns($columns)
  {
    $this->columns = $columns;
  }
  
  public function getColumns()
  {
    return $this->columns;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setPartialResult($partialResult)
  {
    $this->partialResult = $partialResult;
  }
  
  public function getPartialResult()
  {
    return $this->partialResult;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
  
  public function setStatus(Status $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(QueryResult::class, 'Google_Service_SQLAdmin_QueryResult');
