<?php


namespace Google\Service\Sheets;

class UpdateDataSourceRequest extends \Google\Model
{
  protected $dataSourceType = DataSource::class;
  protected $dataSourceDataType = '';
  
  public $fields;

  
  public function setDataSource(DataSource $dataSource)
  {
    $this->dataSource = $dataSource;
  }
  
  public function getDataSource()
  {
    return $this->dataSource;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
}


class_alias(UpdateDataSourceRequest::class, 'Google_Service_Sheets_UpdateDataSourceRequest');
