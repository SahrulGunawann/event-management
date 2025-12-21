<?php


namespace Google\Service\Dataproc;

class NativeBuildInfoUiData extends \Google\Collection
{
  protected $collection_key = 'buildInfo';
  
  public $buildClass;
  protected $buildInfoType = BuildInfo::class;
  protected $buildInfoDataType = 'array';

  
  public function setBuildClass($buildClass)
  {
    $this->buildClass = $buildClass;
  }
  
  public function getBuildClass()
  {
    return $this->buildClass;
  }
  
  public function setBuildInfo($buildInfo)
  {
    $this->buildInfo = $buildInfo;
  }
  
  public function getBuildInfo()
  {
    return $this->buildInfo;
  }
}


class_alias(NativeBuildInfoUiData::class, 'Google_Service_Dataproc_NativeBuildInfoUiData');
