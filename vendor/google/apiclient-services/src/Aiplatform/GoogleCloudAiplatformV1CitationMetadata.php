<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CitationMetadata extends \Google\Collection
{
  protected $collection_key = 'citations';
  protected $citationsType = GoogleCloudAiplatformV1Citation::class;
  protected $citationsDataType = 'array';

  
  public function setCitations($citations)
  {
    $this->citations = $citations;
  }
  
  public function getCitations()
  {
    return $this->citations;
  }
}


class_alias(GoogleCloudAiplatformV1CitationMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CitationMetadata');
