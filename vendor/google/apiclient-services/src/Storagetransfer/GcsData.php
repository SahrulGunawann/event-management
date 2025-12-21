<?php


namespace Google\Service\Storagetransfer;

class GcsData extends \Google\Model
{
  
  public $bucketName;
  
  public $managedFolderTransferEnabled;
  
  public $path;

  
  public function setBucketName($bucketName)
  {
    $this->bucketName = $bucketName;
  }
  
  public function getBucketName()
  {
    return $this->bucketName;
  }
  
  public function setManagedFolderTransferEnabled($managedFolderTransferEnabled)
  {
    $this->managedFolderTransferEnabled = $managedFolderTransferEnabled;
  }
  
  public function getManagedFolderTransferEnabled()
  {
    return $this->managedFolderTransferEnabled;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(GcsData::class, 'Google_Service_Storagetransfer_GcsData');
