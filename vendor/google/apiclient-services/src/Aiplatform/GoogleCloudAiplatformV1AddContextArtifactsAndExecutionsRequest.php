<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1AddContextArtifactsAndExecutionsRequest extends \Google\Collection
{
  protected $collection_key = 'executions';
  
  public $artifacts;
  
  public $executions;

  
  public function setArtifacts($artifacts)
  {
    $this->artifacts = $artifacts;
  }
  
  public function getArtifacts()
  {
    return $this->artifacts;
  }
  
  public function setExecutions($executions)
  {
    $this->executions = $executions;
  }
  
  public function getExecutions()
  {
    return $this->executions;
  }
}


class_alias(GoogleCloudAiplatformV1AddContextArtifactsAndExecutionsRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1AddContextArtifactsAndExecutionsRequest');
