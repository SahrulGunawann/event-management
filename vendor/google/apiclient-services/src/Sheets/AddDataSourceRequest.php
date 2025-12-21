<?php


namespace Google\Service\Sheets;

class AddDataSourceRequest extends \Google\Model
{
  protected $dataSourceType = DataSource::class;
  protected $dataSourceDataType = '';

  
  public function setDataSource(DataSource $dataSource)
  {
    $this->dataSource = $dataSource;
  }
  
  public function getDataSource()
  {
    return $this->dataSource;
  }
}


class_alias(AddDataSourceRequest::class, 'Google_Service_Sheets_AddDataSourceRequest');
