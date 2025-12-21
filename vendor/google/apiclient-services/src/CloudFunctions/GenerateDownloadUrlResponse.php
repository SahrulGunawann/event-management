<?php


namespace Google\Service\CloudFunctions;

class GenerateDownloadUrlResponse extends \Google\Model
{
  
  public $downloadUrl;

  
  public function setDownloadUrl($downloadUrl)
  {
    $this->downloadUrl = $downloadUrl;
  }
  
  public function getDownloadUrl()
  {
    return $this->downloadUrl;
  }
}


class_alias(GenerateDownloadUrlResponse::class, 'Google_Service_CloudFunctions_GenerateDownloadUrlResponse');
