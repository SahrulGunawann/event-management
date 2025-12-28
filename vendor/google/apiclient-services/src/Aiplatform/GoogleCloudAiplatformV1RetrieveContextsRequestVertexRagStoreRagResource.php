<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RetrieveContextsRequestVertexRagStoreRagResource extends \Google\Collection
{
  protected $collection_key = 'ragFileIds';
  
  public $ragCorpus;
  
  public $ragFileIds;

  
  public function setRagCorpus($ragCorpus)
  {
    $this->ragCorpus = $ragCorpus;
  }
  
  public function getRagCorpus()
  {
    return $this->ragCorpus;
  }
  
  public function setRagFileIds($ragFileIds)
  {
    $this->ragFileIds = $ragFileIds;
  }
  
  public function getRagFileIds()
  {
    return $this->ragFileIds;
  }
}


class_alias(GoogleCloudAiplatformV1RetrieveContextsRequestVertexRagStoreRagResource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RetrieveContextsRequestVertexRagStoreRagResource');
