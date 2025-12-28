<?php


namespace Google\Service\Sheets;

class DataSourceChartProperties extends \Google\Model
{
  protected $dataExecutionStatusType = DataExecutionStatus::class;
  protected $dataExecutionStatusDataType = '';
  
  public $dataSourceId;

  
  public function setDataExecutionStatus(DataExecutionStatus $dataExecutionStatus)
  {
    $this->dataExecutionStatus = $dataExecutionStatus;
  }
  
  public function getDataExecutionStatus()
  {
    return $this->dataExecutionStatus;
  }
  
  public function setDataSourceId($dataSourceId)
  {
    $this->dataSourceId = $dataSourceId;
  }
  
  public function getDataSourceId()
  {
    return $this->dataSourceId;
  }
}


class_alias(DataSourceChartProperties::class, 'Google_Service_Sheets_DataSourceChartProperties');
