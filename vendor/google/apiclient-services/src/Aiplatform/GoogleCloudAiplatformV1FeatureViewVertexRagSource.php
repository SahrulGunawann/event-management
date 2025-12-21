<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureViewVertexRagSource extends \Google\Model
{
  
  public $ragCorpusId;
  
  public $uri;

  
  public function setRagCorpusId($ragCorpusId)
  {
    $this->ragCorpusId = $ragCorpusId;
  }
  
  public function getRagCorpusId()
  {
    return $this->ragCorpusId;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureViewVertexRagSource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureViewVertexRagSource');
