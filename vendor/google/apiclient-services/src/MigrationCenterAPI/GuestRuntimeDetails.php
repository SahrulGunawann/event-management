<?php


namespace Google\Service\MigrationCenterAPI;

class GuestRuntimeDetails extends \Google\Model
{
  
  public $domain;
  protected $installedAppsType = GuestInstalledApplicationList::class;
  protected $installedAppsDataType = '';
  
  public $lastBootTime;
  
  public $machineName;
  protected $networkType = RuntimeNetworkInfo::class;
  protected $networkDataType = '';
  protected $openFileListType = OpenFileList::class;
  protected $openFileListDataType = '';
  protected $processesType = RunningProcessList::class;
  protected $processesDataType = '';
  protected $servicesType = RunningServiceList::class;
  protected $servicesDataType = '';

  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setInstalledApps(GuestInstalledApplicationList $installedApps)
  {
    $this->installedApps = $installedApps;
  }
  
  public function getInstalledApps()
  {
    return $this->installedApps;
  }
  
  public function setLastBootTime($lastBootTime)
  {
    $this->lastBootTime = $lastBootTime;
  }
  
  public function getLastBootTime()
  {
    return $this->lastBootTime;
  }
  
  public function setMachineName($machineName)
  {
    $this->machineName = $machineName;
  }
  
  public function getMachineName()
  {
    return $this->machineName;
  }
  
  public function setNetwork(RuntimeNetworkInfo $network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setOpenFileList(OpenFileList $openFileList)
  {
    $this->openFileList = $openFileList;
  }
  
  public function getOpenFileList()
  {
    return $this->openFileList;
  }
  
  public function setProcesses(RunningProcessList $processes)
  {
    $this->processes = $processes;
  }
  
  public function getProcesses()
  {
    return $this->processes;
  }
  
  public function setServices(RunningServiceList $services)
  {
    $this->services = $services;
  }
  
  public function getServices()
  {
    return $this->services;
  }
}


class_alias(GuestRuntimeDetails::class, 'Google_Service_MigrationCenterAPI_GuestRuntimeDetails');
