<?php


namespace Google\Service\AndroidEnterprise;

class CreateEnrollmentTokenResponse extends \Google\Model
{
  protected $enrollmentTokenType = EnrollmentToken::class;
  protected $enrollmentTokenDataType = '';

  
  public function setEnrollmentToken(EnrollmentToken $enrollmentToken)
  {
    $this->enrollmentToken = $enrollmentToken;
  }
  
  public function getEnrollmentToken()
  {
    return $this->enrollmentToken;
  }
}


class_alias(CreateEnrollmentTokenResponse::class, 'Google_Service_AndroidEnterprise_CreateEnrollmentTokenResponse');
