<?php


namespace Google\Service\Dataproc;

class AccessSessionSparkApplicationNativeSqlQueryResponse extends \Google\Model
{
  protected $executionDataType = NativeSqlExecutionUiData::class;
  protected $executionDataDataType = '';

  
  public function setExecutionData(NativeSqlExecutionUiData $executionData)
  {
    $this->executionData = $executionData;
  }
  
  public function getExecutionData()
  {
    return $this->executionData;
  }
}


class_alias(AccessSessionSparkApplicationNativeSqlQueryResponse::class, 'Google_Service_Dataproc_AccessSessionSparkApplicationNativeSqlQueryResponse');
