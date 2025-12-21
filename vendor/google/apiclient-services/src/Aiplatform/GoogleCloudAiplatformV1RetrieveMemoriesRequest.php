<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RetrieveMemoriesRequest extends \Google\Model
{
  
  public $filter;
  
  public $scope;
  protected $similaritySearchParamsType = GoogleCloudAiplatformV1RetrieveMemoriesRequestSimilaritySearchParams::class;
  protected $similaritySearchParamsDataType = '';
  protected $simpleRetrievalParamsType = GoogleCloudAiplatformV1RetrieveMemoriesRequestSimpleRetrievalParams::class;
  protected $simpleRetrievalParamsDataType = '';

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
  
  public function setSimilaritySearchParams(GoogleCloudAiplatformV1RetrieveMemoriesRequestSimilaritySearchParams $similaritySearchParams)
  {
    $this->similaritySearchParams = $similaritySearchParams;
  }
  
  public function getSimilaritySearchParams()
  {
    return $this->similaritySearchParams;
  }
  
  public function setSimpleRetrievalParams(GoogleCloudAiplatformV1RetrieveMemoriesRequestSimpleRetrievalParams $simpleRetrievalParams)
  {
    $this->simpleRetrievalParams = $simpleRetrievalParams;
  }
  
  public function getSimpleRetrievalParams()
  {
    return $this->simpleRetrievalParams;
  }
}


class_alias(GoogleCloudAiplatformV1RetrieveMemoriesRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RetrieveMemoriesRequest');
