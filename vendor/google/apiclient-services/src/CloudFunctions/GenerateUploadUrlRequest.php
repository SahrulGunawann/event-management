<?php


namespace Google\Service\CloudFunctions;

class GenerateUploadUrlRequest extends \Google\Model
{
  
  public const ENVIRONMENT_ENVIRONMENT_UNSPECIFIED = 'ENVIRONMENT_UNSPECIFIED';
  
  public const ENVIRONMENT_GEN_1 = 'GEN_1';
  
  public const ENVIRONMENT_GEN_2 = 'GEN_2';
  
  public $environment;
  
  public $kmsKeyName;

  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
}


class_alias(GenerateUploadUrlRequest::class, 'Google_Service_CloudFunctions_GenerateUploadUrlRequest');
