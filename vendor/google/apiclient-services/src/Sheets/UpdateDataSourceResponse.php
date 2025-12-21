<?php


namespace Google\Service\Sheets;

class UpdateDataSourceResponse extends \Google\Model
{
  protected $dataExecutionStatusType = DataExecutionStatus::class;
  protected $dataExecutionStatusDataType = '';
  protected $dataSourceType = DataSource::class;
  protected $dataSourceDataType = '';

  
  public function setDataExecutionStatus(DataExecutionStatus $dataExecutionStatus)
  {
    $this->dataExecutionStatus = $dataExecutionStatus;
  }
  
  public function getDataExecutionStatus()
  {
    return $this->dataExecutionStatus;
  }
  
  public function setDataSource(DataSource $dataSource)
  {
    $this->dataSource = $dataSource;
  }
  
  public function getDataSource()
  {
    return $this->dataSource;
  }
}


class_alias(UpdateDataSourceResponse::class, 'Google_Service_Sheets_UpdateDataSourceResponse');
