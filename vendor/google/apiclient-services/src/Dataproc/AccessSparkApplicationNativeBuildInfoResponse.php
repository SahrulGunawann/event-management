<?php


namespace Google\Service\Dataproc;

class AccessSparkApplicationNativeBuildInfoResponse extends \Google\Model
{
  protected $buildInfoType = NativeBuildInfoUiData::class;
  protected $buildInfoDataType = '';

  
  public function setBuildInfo(NativeBuildInfoUiData $buildInfo)
  {
    $this->buildInfo = $buildInfo;
  }
  
  public function getBuildInfo()
  {
    return $this->buildInfo;
  }
}


class_alias(AccessSparkApplicationNativeBuildInfoResponse::class, 'Google_Service_Dataproc_AccessSparkApplicationNativeBuildInfoResponse');
