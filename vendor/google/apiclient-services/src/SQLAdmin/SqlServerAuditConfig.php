<?php


namespace Google\Service\SQLAdmin;

class SqlServerAuditConfig extends \Google\Model
{
  
  public $bucket;
  
  public $kind;
  
  public $retentionInterval;
  
  public $uploadInterval;

  
  public function setBucket($bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setRetentionInterval($retentionInterval)
  {
    $this->retentionInterval = $retentionInterval;
  }
  
  public function getRetentionInterval()
  {
    return $this->retentionInterval;
  }
  
  public function setUploadInterval($uploadInterval)
  {
    $this->uploadInterval = $uploadInterval;
  }
  
  public function getUploadInterval()
  {
    return $this->uploadInterval;
  }
}


class_alias(SqlServerAuditConfig::class, 'Google_Service_SQLAdmin_SqlServerAuditConfig');
