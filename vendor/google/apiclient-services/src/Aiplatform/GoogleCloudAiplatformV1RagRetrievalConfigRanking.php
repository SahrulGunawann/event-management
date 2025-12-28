<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagRetrievalConfigRanking extends \Google\Model
{
  protected $llmRankerType = GoogleCloudAiplatformV1RagRetrievalConfigRankingLlmRanker::class;
  protected $llmRankerDataType = '';
  protected $rankServiceType = GoogleCloudAiplatformV1RagRetrievalConfigRankingRankService::class;
  protected $rankServiceDataType = '';

  
  public function setLlmRanker(GoogleCloudAiplatformV1RagRetrievalConfigRankingLlmRanker $llmRanker)
  {
    $this->llmRanker = $llmRanker;
  }
  
  public function getLlmRanker()
  {
    return $this->llmRanker;
  }
  
  public function setRankService(GoogleCloudAiplatformV1RagRetrievalConfigRankingRankService $rankService)
  {
    $this->rankService = $rankService;
  }
  
  public function getRankService()
  {
    return $this->rankService;
  }
}


class_alias(GoogleCloudAiplatformV1RagRetrievalConfigRanking::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagRetrievalConfigRanking');
