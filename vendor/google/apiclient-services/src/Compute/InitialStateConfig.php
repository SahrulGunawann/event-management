<?php


namespace Google\Service\Compute;

class InitialStateConfig extends \Google\Collection
{
  protected $collection_key = 'keks';
  protected $dbsType = FileContentBuffer::class;
  protected $dbsDataType = 'array';
  protected $dbxsType = FileContentBuffer::class;
  protected $dbxsDataType = 'array';
  protected $keksType = FileContentBuffer::class;
  protected $keksDataType = 'array';
  protected $pkType = FileContentBuffer::class;
  protected $pkDataType = '';

  
  public function setDbs($dbs)
  {
    $this->dbs = $dbs;
  }
  
  public function getDbs()
  {
    return $this->dbs;
  }
  
  public function setDbxs($dbxs)
  {
    $this->dbxs = $dbxs;
  }
  
  public function getDbxs()
  {
    return $this->dbxs;
  }
  
  public function setKeks($keks)
  {
    $this->keks = $keks;
  }
  
  public function getKeks()
  {
    return $this->keks;
  }
  
  public function setPk(FileContentBuffer $pk)
  {
    $this->pk = $pk;
  }
  
  public function getPk()
  {
    return $this->pk;
  }
}


class_alias(InitialStateConfig::class, 'Google_Service_Compute_InitialStateConfig');
