<?php


namespace Google\Service\OracleDatabase;

class CloudVmClusterProperties extends \Google\Collection
{
  
  public const COMPUTE_MODEL_COMPUTE_MODEL_UNSPECIFIED = 'COMPUTE_MODEL_UNSPECIFIED';
  
  public const COMPUTE_MODEL_COMPUTE_MODEL_ECPU = 'COMPUTE_MODEL_ECPU';
  
  public const COMPUTE_MODEL_COMPUTE_MODEL_OCPU = 'COMPUTE_MODEL_OCPU';
  
  public const DISK_REDUNDANCY_DISK_REDUNDANCY_UNSPECIFIED = 'DISK_REDUNDANCY_UNSPECIFIED';
  
  public const DISK_REDUNDANCY_HIGH = 'HIGH';
  
  public const DISK_REDUNDANCY_NORMAL = 'NORMAL';
  
  public const LICENSE_TYPE_LICENSE_TYPE_UNSPECIFIED = 'LICENSE_TYPE_UNSPECIFIED';
  
  public const LICENSE_TYPE_LICENSE_INCLUDED = 'LICENSE_INCLUDED';
  
  public const LICENSE_TYPE_BRING_YOUR_OWN_LICENSE = 'BRING_YOUR_OWN_LICENSE';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_AVAILABLE = 'AVAILABLE';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_TERMINATING = 'TERMINATING';
  
  public const STATE_TERMINATED = 'TERMINATED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_MAINTENANCE_IN_PROGRESS = 'MAINTENANCE_IN_PROGRESS';
  protected $collection_key = 'sshPublicKeys';
  
  public $clusterName;
  
  public $compartmentId;
  
  public $computeModel;
  
  public $cpuCoreCount;
  
  public $dataStorageSizeTb;
  
  public $dbNodeStorageSizeGb;
  
  public $dbServerOcids;
  protected $diagnosticsDataCollectionOptionsType = DataCollectionOptions::class;
  protected $diagnosticsDataCollectionOptionsDataType = '';
  
  public $diskRedundancy;
  
  public $dnsListenerIp;
  
  public $domain;
  
  public $giVersion;
  
  public $hostname;
  
  public $hostnamePrefix;
  
  public $licenseType;
  
  public $localBackupEnabled;
  
  public $memorySizeGb;
  
  public $nodeCount;
  
  public $ociUrl;
  
  public $ocid;
  
  public $ocpuCount;
  
  public $scanDns;
  
  public $scanDnsRecordId;
  
  public $scanIpIds;
  
  public $scanListenerPortTcp;
  
  public $scanListenerPortTcpSsl;
  
  public $shape;
  
  public $sparseDiskgroupEnabled;
  
  public $sshPublicKeys;
  
  public $state;
  
  public $storageSizeGb;
  
  public $systemVersion;
  protected $timeZoneType = TimeZone::class;
  protected $timeZoneDataType = '';

  
  public function setClusterName($clusterName)
  {
    $this->clusterName = $clusterName;
  }
  
  public function getClusterName()
  {
    return $this->clusterName;
  }
  
  public function setCompartmentId($compartmentId)
  {
    $this->compartmentId = $compartmentId;
  }
  
  public function getCompartmentId()
  {
    return $this->compartmentId;
  }
  
  public function setComputeModel($computeModel)
  {
    $this->computeModel = $computeModel;
  }
  
  public function getComputeModel()
  {
    return $this->computeModel;
  }
  
  public function setCpuCoreCount($cpuCoreCount)
  {
    $this->cpuCoreCount = $cpuCoreCount;
  }
  
  public function getCpuCoreCount()
  {
    return $this->cpuCoreCount;
  }
  public function setDataStorageSizeTb($dataStorageSizeTb)
  {
    $this->dataStorageSizeTb = $dataStorageSizeTb;
  }
  public function getDataStorageSizeTb()
  {
    return $this->dataStorageSizeTb;
  }
  
  public function setDbNodeStorageSizeGb($dbNodeStorageSizeGb)
  {
    $this->dbNodeStorageSizeGb = $dbNodeStorageSizeGb;
  }
  
  public function getDbNodeStorageSizeGb()
  {
    return $this->dbNodeStorageSizeGb;
  }
  
  public function setDbServerOcids($dbServerOcids)
  {
    $this->dbServerOcids = $dbServerOcids;
  }
  
  public function getDbServerOcids()
  {
    return $this->dbServerOcids;
  }
  
  public function setDiagnosticsDataCollectionOptions(DataCollectionOptions $diagnosticsDataCollectionOptions)
  {
    $this->diagnosticsDataCollectionOptions = $diagnosticsDataCollectionOptions;
  }
  
  public function getDiagnosticsDataCollectionOptions()
  {
    return $this->diagnosticsDataCollectionOptions;
  }
  
  public function setDiskRedundancy($diskRedundancy)
  {
    $this->diskRedundancy = $diskRedundancy;
  }
  
  public function getDiskRedundancy()
  {
    return $this->diskRedundancy;
  }
  
  public function setDnsListenerIp($dnsListenerIp)
  {
    $this->dnsListenerIp = $dnsListenerIp;
  }
  
  public function getDnsListenerIp()
  {
    return $this->dnsListenerIp;
  }
  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setGiVersion($giVersion)
  {
    $this->giVersion = $giVersion;
  }
  
  public function getGiVersion()
  {
    return $this->giVersion;
  }
  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setHostnamePrefix($hostnamePrefix)
  {
    $this->hostnamePrefix = $hostnamePrefix;
  }
  
  public function getHostnamePrefix()
  {
    return $this->hostnamePrefix;
  }
  
  public function setLicenseType($licenseType)
  {
    $this->licenseType = $licenseType;
  }
  
  public function getLicenseType()
  {
    return $this->licenseType;
  }
  
  public function setLocalBackupEnabled($localBackupEnabled)
  {
    $this->localBackupEnabled = $localBackupEnabled;
  }
  
  public function getLocalBackupEnabled()
  {
    return $this->localBackupEnabled;
  }
  
  public function setMemorySizeGb($memorySizeGb)
  {
    $this->memorySizeGb = $memorySizeGb;
  }
  
  public function getMemorySizeGb()
  {
    return $this->memorySizeGb;
  }
  
  public function setNodeCount($nodeCount)
  {
    $this->nodeCount = $nodeCount;
  }
  
  public function getNodeCount()
  {
    return $this->nodeCount;
  }
  
  public function setOciUrl($ociUrl)
  {
    $this->ociUrl = $ociUrl;
  }
  
  public function getOciUrl()
  {
    return $this->ociUrl;
  }
  
  public function setOcid($ocid)
  {
    $this->ocid = $ocid;
  }
  
  public function getOcid()
  {
    return $this->ocid;
  }
  
  public function setOcpuCount($ocpuCount)
  {
    $this->ocpuCount = $ocpuCount;
  }
  
  public function getOcpuCount()
  {
    return $this->ocpuCount;
  }
  
  public function setScanDns($scanDns)
  {
    $this->scanDns = $scanDns;
  }
  
  public function getScanDns()
  {
    return $this->scanDns;
  }
  
  public function setScanDnsRecordId($scanDnsRecordId)
  {
    $this->scanDnsRecordId = $scanDnsRecordId;
  }
  
  public function getScanDnsRecordId()
  {
    return $this->scanDnsRecordId;
  }
  
  public function setScanIpIds($scanIpIds)
  {
    $this->scanIpIds = $scanIpIds;
  }
  
  public function getScanIpIds()
  {
    return $this->scanIpIds;
  }
  
  public function setScanListenerPortTcp($scanListenerPortTcp)
  {
    $this->scanListenerPortTcp = $scanListenerPortTcp;
  }
  
  public function getScanListenerPortTcp()
  {
    return $this->scanListenerPortTcp;
  }
  
  public function setScanListenerPortTcpSsl($scanListenerPortTcpSsl)
  {
    $this->scanListenerPortTcpSsl = $scanListenerPortTcpSsl;
  }
  
  public function getScanListenerPortTcpSsl()
  {
    return $this->scanListenerPortTcpSsl;
  }
  
  public function setShape($shape)
  {
    $this->shape = $shape;
  }
  
  public function getShape()
  {
    return $this->shape;
  }
  
  public function setSparseDiskgroupEnabled($sparseDiskgroupEnabled)
  {
    $this->sparseDiskgroupEnabled = $sparseDiskgroupEnabled;
  }
  
  public function getSparseDiskgroupEnabled()
  {
    return $this->sparseDiskgroupEnabled;
  }
  
  public function setSshPublicKeys($sshPublicKeys)
  {
    $this->sshPublicKeys = $sshPublicKeys;
  }
  
  public function getSshPublicKeys()
  {
    return $this->sshPublicKeys;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStorageSizeGb($storageSizeGb)
  {
    $this->storageSizeGb = $storageSizeGb;
  }
  
  public function getStorageSizeGb()
  {
    return $this->storageSizeGb;
  }
  
  public function setSystemVersion($systemVersion)
  {
    $this->systemVersion = $systemVersion;
  }
  
  public function getSystemVersion()
  {
    return $this->systemVersion;
  }
  
  public function setTimeZone(TimeZone $timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
}


class_alias(CloudVmClusterProperties::class, 'Google_Service_OracleDatabase_CloudVmClusterProperties');
