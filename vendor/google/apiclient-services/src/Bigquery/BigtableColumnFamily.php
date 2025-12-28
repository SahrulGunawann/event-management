<?php


namespace Google\Service\Bigquery;

class BigtableColumnFamily extends \Google\Collection
{
  protected $collection_key = 'columns';
  protected $columnsType = BigtableColumn::class;
  protected $columnsDataType = 'array';
  
  public $encoding;
  
  public $familyId;
  
  public $onlyReadLatest;
  
  public $type;

  
  public function setColumns($columns)
  {
    $this->columns = $columns;
  }
  
  public function getColumns()
  {
    return $this->columns;
  }
  
  public function setEncoding($encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
  }
  
  public function setFamilyId($familyId)
  {
    $this->familyId = $familyId;
  }
  
  public function getFamilyId()
  {
    return $this->familyId;
  }
  
  public function setOnlyReadLatest($onlyReadLatest)
  {
    $this->onlyReadLatest = $onlyReadLatest;
  }
  
  public function getOnlyReadLatest()
  {
    return $this->onlyReadLatest;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(BigtableColumnFamily::class, 'Google_Service_Bigquery_BigtableColumnFamily');
