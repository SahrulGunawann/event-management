<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RetrieveMemoriesRequestSimilaritySearchParams extends \Google\Model
{
  
  public $searchQuery;
  
  public $topK;

  
  public function setSearchQuery($searchQuery)
  {
    $this->searchQuery = $searchQuery;
  }
  
  public function getSearchQuery()
  {
    return $this->searchQuery;
  }
  
  public function setTopK($topK)
  {
    $this->topK = $topK;
  }
  
  public function getTopK()
  {
    return $this->topK;
  }
}


class_alias(GoogleCloudAiplatformV1RetrieveMemoriesRequestSimilaritySearchParams::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RetrieveMemoriesRequestSimilaritySearchParams');
