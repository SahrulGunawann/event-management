<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListRagCorporaResponse extends \Google\Collection
{
  protected $collection_key = 'ragCorpora';
  
  public $nextPageToken;
  protected $ragCorporaType = GoogleCloudAiplatformV1RagCorpus::class;
  protected $ragCorporaDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRagCorpora($ragCorpora)
  {
    $this->ragCorpora = $ragCorpora;
  }
  
  public function getRagCorpora()
  {
    return $this->ragCorpora;
  }
}


class_alias(GoogleCloudAiplatformV1ListRagCorporaResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListRagCorporaResponse');
