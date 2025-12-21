<?php


namespace Google\Service\MyBusinessVerifications;

class GenerateInstantVerificationTokenResponse extends \Google\Model
{
  
  public const RESULT_RESULT_UNSPECIFIED = 'RESULT_UNSPECIFIED';
  
  public const RESULT_SUCCEEDED = 'SUCCEEDED';
  
  public const RESULT_FAILED = 'FAILED';
  
  public $instantVerificationToken;
  
  public $result;

  
  public function setInstantVerificationToken($instantVerificationToken)
  {
    $this->instantVerificationToken = $instantVerificationToken;
  }
  
  public function getInstantVerificationToken()
  {
    return $this->instantVerificationToken;
  }
  
  public function setResult($result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(GenerateInstantVerificationTokenResponse::class, 'Google_Service_MyBusinessVerifications_GenerateInstantVerificationTokenResponse');
