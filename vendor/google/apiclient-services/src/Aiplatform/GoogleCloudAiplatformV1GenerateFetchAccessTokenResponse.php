<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GenerateFetchAccessTokenResponse extends \Google\Model
{
  
  public $accessToken;
  
  public $expireTime;

  
  public function setAccessToken($accessToken)
  {
    $this->accessToken = $accessToken;
  }
  
  public function getAccessToken()
  {
    return $this->accessToken;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
}


class_alias(GoogleCloudAiplatformV1GenerateFetchAccessTokenResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GenerateFetchAccessTokenResponse');
