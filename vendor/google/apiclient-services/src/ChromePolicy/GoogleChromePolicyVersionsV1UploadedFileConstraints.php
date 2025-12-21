<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyVersionsV1UploadedFileConstraints extends \Google\Collection
{
  protected $collection_key = 'supportedContentTypes';
  
  public $sizeLimitBytes;
  
  public $supportedContentTypes;

  
  public function setSizeLimitBytes($sizeLimitBytes)
  {
    $this->sizeLimitBytes = $sizeLimitBytes;
  }
  
  public function getSizeLimitBytes()
  {
    return $this->sizeLimitBytes;
  }
  
  public function setSupportedContentTypes($supportedContentTypes)
  {
    $this->supportedContentTypes = $supportedContentTypes;
  }
  
  public function getSupportedContentTypes()
  {
    return $this->supportedContentTypes;
  }
}


class_alias(GoogleChromePolicyVersionsV1UploadedFileConstraints::class, 'Google_Service_ChromePolicy_GoogleChromePolicyVersionsV1UploadedFileConstraints');
