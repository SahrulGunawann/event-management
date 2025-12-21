<?php


namespace Google\Service\MigrationCenterAPI;

class GuestConfigDetails extends \Google\Model
{
  
  public const SELINUX_MODE_SE_LINUX_MODE_UNSPECIFIED = 'SE_LINUX_MODE_UNSPECIFIED';
  
  public const SELINUX_MODE_SE_LINUX_MODE_DISABLED = 'SE_LINUX_MODE_DISABLED';
  
  public const SELINUX_MODE_SE_LINUX_MODE_PERMISSIVE = 'SE_LINUX_MODE_PERMISSIVE';
  
  public const SELINUX_MODE_SE_LINUX_MODE_ENFORCING = 'SE_LINUX_MODE_ENFORCING';
  protected $fstabType = FstabEntryList::class;
  protected $fstabDataType = '';
  protected $hostsType = HostsEntryList::class;
  protected $hostsDataType = '';
  
  public $issue;
  protected $nfsExportsType = NfsExportList::class;
  protected $nfsExportsDataType = '';
  
  public $selinuxMode;

  
  public function setFstab(FstabEntryList $fstab)
  {
    $this->fstab = $fstab;
  }
  
  public function getFstab()
  {
    return $this->fstab;
  }
  
  public function setHosts(HostsEntryList $hosts)
  {
    $this->hosts = $hosts;
  }
  
  public function getHosts()
  {
    return $this->hosts;
  }
  
  public function setIssue($issue)
  {
    $this->issue = $issue;
  }
  
  public function getIssue()
  {
    return $this->issue;
  }
  
  public function setNfsExports(NfsExportList $nfsExports)
  {
    $this->nfsExports = $nfsExports;
  }
  
  public function getNfsExports()
  {
    return $this->nfsExports;
  }
  
  public function setSelinuxMode($selinuxMode)
  {
    $this->selinuxMode = $selinuxMode;
  }
  
  public function getSelinuxMode()
  {
    return $this->selinuxMode;
  }
}


class_alias(GuestConfigDetails::class, 'Google_Service_MigrationCenterAPI_GuestConfigDetails');
