<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PipelineTaskDetailArtifactList extends \Google\Collection
{
  protected $collection_key = 'artifacts';
  protected $artifactsType = GoogleCloudAiplatformV1Artifact::class;
  protected $artifactsDataType = 'array';

  
  public function setArtifacts($artifacts)
  {
    $this->artifacts = $artifacts;
  }
  
  public function getArtifacts()
  {
    return $this->artifacts;
  }
}


class_alias(GoogleCloudAiplatformV1PipelineTaskDetailArtifactList::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PipelineTaskDetailArtifactList');
