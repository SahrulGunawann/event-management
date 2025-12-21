<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1LineageSubgraph extends \Google\Collection
{
  protected $collection_key = 'executions';
  protected $artifactsType = GoogleCloudAiplatformV1Artifact::class;
  protected $artifactsDataType = 'array';
  protected $eventsType = GoogleCloudAiplatformV1Event::class;
  protected $eventsDataType = 'array';
  protected $executionsType = GoogleCloudAiplatformV1Execution::class;
  protected $executionsDataType = 'array';

  
  public function setArtifacts($artifacts)
  {
    $this->artifacts = $artifacts;
  }
  
  public function getArtifacts()
  {
    return $this->artifacts;
  }
  
  public function setEvents($events)
  {
    $this->events = $events;
  }
  
  public function getEvents()
  {
    return $this->events;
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


class_alias(GoogleCloudAiplatformV1LineageSubgraph::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1LineageSubgraph');
