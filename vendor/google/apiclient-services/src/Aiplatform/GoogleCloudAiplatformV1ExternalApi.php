<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExternalApi extends \Google\Model
{
  
  public const API_SPEC_API_SPEC_UNSPECIFIED = 'API_SPEC_UNSPECIFIED';
  
  public const API_SPEC_SIMPLE_SEARCH = 'SIMPLE_SEARCH';
  
  public const API_SPEC_ELASTIC_SEARCH = 'ELASTIC_SEARCH';
  protected $apiAuthType = GoogleCloudAiplatformV1ApiAuth::class;
  protected $apiAuthDataType = '';
  
  public $apiSpec;
  protected $authConfigType = GoogleCloudAiplatformV1AuthConfig::class;
  protected $authConfigDataType = '';
  protected $elasticSearchParamsType = GoogleCloudAiplatformV1ExternalApiElasticSearchParams::class;
  protected $elasticSearchParamsDataType = '';
  
  public $endpoint;
  protected $simpleSearchParamsType = GoogleCloudAiplatformV1ExternalApiSimpleSearchParams::class;
  protected $simpleSearchParamsDataType = '';

  
  public function setApiAuth(GoogleCloudAiplatformV1ApiAuth $apiAuth)
  {
    $this->apiAuth = $apiAuth;
  }
  
  public function getApiAuth()
  {
    return $this->apiAuth;
  }
  
  public function setApiSpec($apiSpec)
  {
    $this->apiSpec = $apiSpec;
  }
  
  public function getApiSpec()
  {
    return $this->apiSpec;
  }
  
  public function setAuthConfig(GoogleCloudAiplatformV1AuthConfig $authConfig)
  {
    $this->authConfig = $authConfig;
  }
  
  public function getAuthConfig()
  {
    return $this->authConfig;
  }
  
  public function setElasticSearchParams(GoogleCloudAiplatformV1ExternalApiElasticSearchParams $elasticSearchParams)
  {
    $this->elasticSearchParams = $elasticSearchParams;
  }
  
  public function getElasticSearchParams()
  {
    return $this->elasticSearchParams;
  }
  
  public function setEndpoint($endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
  
  public function setSimpleSearchParams(GoogleCloudAiplatformV1ExternalApiSimpleSearchParams $simpleSearchParams)
  {
    $this->simpleSearchParams = $simpleSearchParams;
  }
  
  public function getSimpleSearchParams()
  {
    return $this->simpleSearchParams;
  }
}


class_alias(GoogleCloudAiplatformV1ExternalApi::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExternalApi');
