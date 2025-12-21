<?php


namespace Google\Service\Dataproc;

class AccessSessionSparkApplicationNativeBuildInfoResponse extends \Google\Model
{
  protected $executionDataType = NativeBuildInfoUiData::class;
  protected $executionDataDataType = '';

  
  public function setExecutionData(NativeBuildInfoUiData $executionData)
  {
    $this->executionData = $executionData;
  }
  
  public function getExecutionData()
  {
    return $this->executionData;
  }
}


class_alias(AccessSessionSparkApplicationNativeBuildInfoResponse::class, 'Google_Service_Dataproc_AccessSessionSparkApplicationNativeBuildInfoResponse');
