<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyVersionsV1UploadPolicyFileResponse extends \Google\Model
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


class_alias(GoogleChromePolicyVersionsV1UploadPolicyFileResponse::class, 'Google_Service_ChromePolicy_GoogleChromePolicyVersionsV1UploadPolicyFileResponse');
