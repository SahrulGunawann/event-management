<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagRetrievalConfig extends \Google\Model
{
  protected $filterType = GoogleCloudAiplatformV1RagRetrievalConfigFilter::class;
  protected $filterDataType = '';
  protected $rankingType = GoogleCloudAiplatformV1RagRetrievalConfigRanking::class;
  protected $rankingDataType = '';
  
  public $topK;

  
  public function setFilter(GoogleCloudAiplatformV1RagRetrievalConfigFilter $filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setRanking(GoogleCloudAiplatformV1RagRetrievalConfigRanking $ranking)
  {
    $this->ranking = $ranking;
  }
  
  public function getRanking()
  {
    return $this->ranking;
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


class_alias(GoogleCloudAiplatformV1RagRetrievalConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagRetrievalConfig');
