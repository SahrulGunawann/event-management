<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GroundingChunkMapsPlaceAnswerSources extends \Google\Collection
{
  protected $collection_key = 'reviewSnippets';
  protected $reviewSnippetsType = GoogleCloudAiplatformV1GroundingChunkMapsPlaceAnswerSourcesReviewSnippet::class;
  protected $reviewSnippetsDataType = 'array';

  
  public function setReviewSnippets($reviewSnippets)
  {
    $this->reviewSnippets = $reviewSnippets;
  }
  
  public function getReviewSnippets()
  {
    return $this->reviewSnippets;
  }
}


class_alias(GoogleCloudAiplatformV1GroundingChunkMapsPlaceAnswerSources::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GroundingChunkMapsPlaceAnswerSources');
