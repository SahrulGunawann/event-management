<?php


namespace Google\Service\Vault;

class CloudStorageSink extends \Google\Collection
{
  protected $collection_key = 'files';
  protected $filesType = CloudStorageFile::class;
  protected $filesDataType = 'array';

  
  public function setFiles($files)
  {
    $this->files = $files;
  }
  
  public function getFiles()
  {
    return $this->files;
  }
}


class_alias(CloudStorageSink::class, 'Google_Service_Vault_CloudStorageSink');
