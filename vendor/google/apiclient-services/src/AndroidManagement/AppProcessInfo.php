<?php


namespace Google\Service\AndroidManagement;

class AppProcessInfo extends \Google\Collection
{
  protected $collection_key = 'packageNames';
  
  public $apkSha256Hash;
  
  public $packageNames;
  
  public $pid;
  
  public $processName;
  
  public $seinfo;
  
  public $startTime;
  
  public $uid;

  
  public function setApkSha256Hash($apkSha256Hash)
  {
    $this->apkSha256Hash = $apkSha256Hash;
  }
  
  public function getApkSha256Hash()
  {
    return $this->apkSha256Hash;
  }
  
  public function setPackageNames($packageNames)
  {
    $this->packageNames = $packageNames;
  }
  
  public function getPackageNames()
  {
    return $this->packageNames;
  }
  
  public function setPid($pid)
  {
    $this->pid = $pid;
  }
  
  public function getPid()
  {
    return $this->pid;
  }
  
  public function setProcessName($processName)
  {
    $this->processName = $processName;
  }
  
  public function getProcessName()
  {
    return $this->processName;
  }
  
  public function setSeinfo($seinfo)
  {
    $this->seinfo = $seinfo;
  }
  
  public function getSeinfo()
  {
    return $this->seinfo;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
}


class_alias(AppProcessInfo::class, 'Google_Service_AndroidManagement_AppProcessInfo');
