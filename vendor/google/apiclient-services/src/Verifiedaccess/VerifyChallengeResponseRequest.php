<?php


namespace Google\Service\Verifiedaccess;

class VerifyChallengeResponseRequest extends \Google\Model
{
  
  public $challengeResponse;
  
  public $expectedIdentity;

  
  public function setChallengeResponse($challengeResponse)
  {
    $this->challengeResponse = $challengeResponse;
  }
  
  public function getChallengeResponse()
  {
    return $this->challengeResponse;
  }
  
  public function setExpectedIdentity($expectedIdentity)
  {
    $this->expectedIdentity = $expectedIdentity;
  }
  
  public function getExpectedIdentity()
  {
    return $this->expectedIdentity;
  }
}


class_alias(VerifyChallengeResponseRequest::class, 'Google_Service_Verifiedaccess_VerifyChallengeResponseRequest');
