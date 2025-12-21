<?php


namespace Google\Service\BackupforGKE;

class GetBackupIndexDownloadUrlResponse extends \Google\Model
{
  
  public $signedUrl;

  
  public function setSignedUrl($signedUrl)
  {
    $this->signedUrl = $signedUrl;
  }
  
  public function getSignedUrl()
  {
    return $this->signedUrl;
  }
}


class_alias(GetBackupIndexDownloadUrlResponse::class, 'Google_Service_BackupforGKE_GetBackupIndexDownloadUrlResponse');
