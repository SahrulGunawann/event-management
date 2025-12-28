<?php


namespace Google\Service\CloudAlloyDBAdmin;

class RestoreFromCloudSQLRequest extends \Google\Model
{
  protected $cloudsqlBackupRunSourceType = CloudSQLBackupRunSource::class;
  protected $cloudsqlBackupRunSourceDataType = '';
  protected $clusterType = Cluster::class;
  protected $clusterDataType = '';
  
  public $clusterId;

  
  public function setCloudsqlBackupRunSource(CloudSQLBackupRunSource $cloudsqlBackupRunSource)
  {
    $this->cloudsqlBackupRunSource = $cloudsqlBackupRunSource;
  }
  
  public function getCloudsqlBackupRunSource()
  {
    return $this->cloudsqlBackupRunSource;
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
}


class_alias(RestoreFromCloudSQLRequest::class, 'Google_Service_CloudAlloyDBAdmin_RestoreFromCloudSQLRequest');
