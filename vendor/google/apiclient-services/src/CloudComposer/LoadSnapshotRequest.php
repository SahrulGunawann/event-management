<?php


namespace Google\Service\CloudComposer;

class LoadSnapshotRequest extends \Google\Model
{
  
  public $skipAirflowOverridesSetting;
  
  public $skipEnvironmentVariablesSetting;
  
  public $skipGcsDataCopying;
  
  public $skipPypiPackagesInstallation;
  
  public $snapshotPath;

  
  public function setSkipAirflowOverridesSetting($skipAirflowOverridesSetting)
  {
    $this->skipAirflowOverridesSetting = $skipAirflowOverridesSetting;
  }
  
  public function getSkipAirflowOverridesSetting()
  {
    return $this->skipAirflowOverridesSetting;
  }
  
  public function setSkipEnvironmentVariablesSetting($skipEnvironmentVariablesSetting)
  {
    $this->skipEnvironmentVariablesSetting = $skipEnvironmentVariablesSetting;
  }
  
  public function getSkipEnvironmentVariablesSetting()
  {
    return $this->skipEnvironmentVariablesSetting;
  }
  
  public function setSkipGcsDataCopying($skipGcsDataCopying)
  {
    $this->skipGcsDataCopying = $skipGcsDataCopying;
  }
  
  public function getSkipGcsDataCopying()
  {
    return $this->skipGcsDataCopying;
  }
  
  public function setSkipPypiPackagesInstallation($skipPypiPackagesInstallation)
  {
    $this->skipPypiPackagesInstallation = $skipPypiPackagesInstallation;
  }
  
  public function getSkipPypiPackagesInstallation()
  {
    return $this->skipPypiPackagesInstallation;
  }
  
  public function setSnapshotPath($snapshotPath)
  {
    $this->snapshotPath = $snapshotPath;
  }
  
  public function getSnapshotPath()
  {
    return $this->snapshotPath;
  }
}


class_alias(LoadSnapshotRequest::class, 'Google_Service_CloudComposer_LoadSnapshotRequest');
