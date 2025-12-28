<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CorroborateContentResponse extends \Google\Collection
{
  protected $collection_key = 'claims';
  protected $claimsType = GoogleCloudAiplatformV1Claim::class;
  protected $claimsDataType = 'array';
  
  public $corroborationScore;

  
  public function setClaims($claims)
  {
    $this->claims = $claims;
  }
  
  public function getClaims()
  {
    return $this->claims;
  }
  
  public function setCorroborationScore($corroborationScore)
  {
    $this->corroborationScore = $corroborationScore;
  }
  
  public function getCorroborationScore()
  {
    return $this->corroborationScore;
  }
}


class_alias(GoogleCloudAiplatformV1CorroborateContentResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CorroborateContentResponse');
