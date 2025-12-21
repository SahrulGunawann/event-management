<?php


namespace Google\Service\Dataproc;

class AccessSessionSparkApplicationSqlQueryResponse extends \Google\Model
{
  protected $executionDataType = SqlExecutionUiData::class;
  protected $executionDataDataType = '';

  
  public function setExecutionData(SqlExecutionUiData $executionData)
  {
    $this->executionData = $executionData;
  }
  
  public function getExecutionData()
  {
    return $this->executionData;
  }
}


class_alias(AccessSessionSparkApplicationSqlQueryResponse::class, 'Google_Service_Dataproc_AccessSessionSparkApplicationSqlQueryResponse');
