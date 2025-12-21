<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NotebookExecutionJobGcsNotebookSource extends \Google\Model
{
  
  public $generation;
  
  public $uri;

  
  public function setGeneration($generation)
  {
    $this->generation = $generation;
  }
  
  public function getGeneration()
  {
    return $this->generation;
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


class_alias(GoogleCloudAiplatformV1NotebookExecutionJobGcsNotebookSource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NotebookExecutionJobGcsNotebookSource');
