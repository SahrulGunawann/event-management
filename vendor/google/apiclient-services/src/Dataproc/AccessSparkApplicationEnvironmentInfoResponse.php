<?php


namespace Google\Service\Dataproc;

class AccessSparkApplicationEnvironmentInfoResponse extends \Google\Model
{
  protected $applicationEnvironmentInfoType = ApplicationEnvironmentInfo::class;
  protected $applicationEnvironmentInfoDataType = '';

  
  public function setApplicationEnvironmentInfo(ApplicationEnvironmentInfo $applicationEnvironmentInfo)
  {
    $this->applicationEnvironmentInfo = $applicationEnvironmentInfo;
  }
  
  public function getApplicationEnvironmentInfo()
  {
    return $this->applicationEnvironmentInfo;
  }
}


class_alias(AccessSparkApplicationEnvironmentInfoResponse::class, 'Google_Service_Dataproc_AccessSparkApplicationEnvironmentInfoResponse');
