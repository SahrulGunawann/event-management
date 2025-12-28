<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyV1UploadPolicyFileResponse extends \Google\Model
{
  
  public $downloadUri;

  
  public function setDownloadUri($downloadUri)
  {
    $this->downloadUri = $downloadUri;
  }
  
  public function getDownloadUri()
  {
    return $this->downloadUri;
  }
}


class_alias(GoogleChromePolicyV1UploadPolicyFileResponse::class, 'Google_Service_ChromePolicy_GoogleChromePolicyV1UploadPolicyFileResponse');
