<?php


namespace Google\Service\Sheets;

class RefreshDataSourceRequest extends \Google\Model
{
  
  public $dataSourceId;
  
  public $force;
  
  public $isAll;
  protected $referencesType = DataSourceObjectReferences::class;
  protected $referencesDataType = '';

  
  public function setDataSourceId($dataSourceId)
  {
    $this->dataSourceId = $dataSourceId;
  }
  
  public function getDataSourceId()
  {
    return $this->dataSourceId;
  }
  
  public function setForce($force)
  {
    $this->force = $force;
  }
  
  public function getForce()
  {
    return $this->force;
  }
  
  public function setIsAll($isAll)
  {
    $this->isAll = $isAll;
  }
  
  public function getIsAll()
  {
    return $this->isAll;
  }
  
  public function setReferences(DataSourceObjectReferences $references)
  {
    $this->references = $references;
  }
  
  public function getReferences()
  {
    return $this->references;
  }
}


class_alias(RefreshDataSourceRequest::class, 'Google_Service_Sheets_RefreshDataSourceRequest');
