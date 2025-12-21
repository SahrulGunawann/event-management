<?php


namespace Google\Service\CloudRedis;

class BackupFile extends \Google\Model
{
  
  public $createTime;
  
  public $fileName;
  
  public $sizeBytes;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setFileName($fileName)
  {
    $this->fileName = $fileName;
  }
  
  public function getFileName()
  {
    return $this->fileName;
  }
  
  public function setSizeBytes($sizeBytes)
  {
    $this->sizeBytes = $sizeBytes;
  }
  
  public function getSizeBytes()
  {
    return $this->sizeBytes;
  }
}


class_alias(BackupFile::class, 'Google_Service_CloudRedis_BackupFile');
