<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ComputeTokensResponse extends \Google\Collection
{
  protected $collection_key = 'tokensInfo';
  protected $tokensInfoType = GoogleCloudAiplatformV1TokensInfo::class;
  protected $tokensInfoDataType = 'array';

  
  public function setTokensInfo($tokensInfo)
  {
    $this->tokensInfo = $tokensInfo;
  }
  
  public function getTokensInfo()
  {
    return $this->tokensInfo;
  }
}


class_alias(GoogleCloudAiplatformV1ComputeTokensResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ComputeTokensResponse');
