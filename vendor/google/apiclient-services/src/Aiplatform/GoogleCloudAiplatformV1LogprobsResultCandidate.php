<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1LogprobsResultCandidate extends \Google\Model
{
  
  public $logProbability;
  
  public $token;
  
  public $tokenId;

  
  public function setLogProbability($logProbability)
  {
    $this->logProbability = $logProbability;
  }
  
  public function getLogProbability()
  {
    return $this->logProbability;
  }
  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
  
  public function setTokenId($tokenId)
  {
    $this->tokenId = $tokenId;
  }
  
  public function getTokenId()
  {
    return $this->tokenId;
  }
}


class_alias(GoogleCloudAiplatformV1LogprobsResultCandidate::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1LogprobsResultCandidate');
