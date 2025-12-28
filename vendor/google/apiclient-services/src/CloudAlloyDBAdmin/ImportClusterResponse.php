<?php


namespace Google\Service\CloudAlloyDBAdmin;

class ImportClusterResponse extends \Google\Model
{
  
  public $bytesDownloaded;

  
  public function setBytesDownloaded($bytesDownloaded)
  {
    $this->bytesDownloaded = $bytesDownloaded;
  }
  
  public function getBytesDownloaded()
  {
    return $this->bytesDownloaded;
  }
}


class_alias(ImportClusterResponse::class, 'Google_Service_CloudAlloyDBAdmin_ImportClusterResponse');
