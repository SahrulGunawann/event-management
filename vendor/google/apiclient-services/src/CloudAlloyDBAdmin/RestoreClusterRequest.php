<?php


namespace Google\Service\CloudAlloyDBAdmin;

class RestoreClusterRequest extends \Google\Model
{
  protected $backupSourceType = BackupSource::class;
  protected $backupSourceDataType = '';
  protected $backupdrBackupSourceType = BackupDrBackupSource::class;
  protected $backupdrBackupSourceDataType = '';
  protected $backupdrPitrSourceType = BackupDrPitrSource::class;
  protected $backupdrPitrSourceDataType = '';
  protected $clusterType = Cluster::class;
  protected $clusterDataType = '';
  
  public $clusterId;
  protected $continuousBackupSourceType = ContinuousBackupSource::class;
  protected $continuousBackupSourceDataType = '';
  
  public $requestId;
  
  public $validateOnly;

  
  public function setBackupSource(BackupSource $backupSource)
  {
    $this->backupSource = $backupSource;
  }
  
  public function getBackupSource()
  {
    return $this->backupSource;
  }
  
  public function setBackupdrBackupSource(BackupDrBackupSource $backupdrBackupSource)
  {
    $this->backupdrBackupSource = $backupdrBackupSource;
  }
  
  public function getBackupdrBackupSource()
  {
    return $this->backupdrBackupSource;
  }
  
  public function setBackupdrPitrSource(BackupDrPitrSource $backupdrPitrSource)
  {
    $this->backupdrPitrSource = $backupdrPitrSource;
  }
  
  public function getBackupdrPitrSource()
  {
    return $this->backupdrPitrSource;
  }
  
  public function setCluster(Cluster $cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
  
  public function setClusterId($clusterId)
  {
    $this->clusterId = $clusterId;
  }
  
  public function getClusterId()
  {
    return $this->clusterId;
  }
  
  public function setContinuousBackupSource(ContinuousBackupSource $continuousBackupSource)
  {
    $this->continuousBackupSource = $continuousBackupSource;
  }
  
  public function getContinuousBackupSource()
  {
    return $this->continuousBackupSource;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(RestoreClusterRequest::class, 'Google_Service_CloudAlloyDBAdmin_RestoreClusterRequest');
