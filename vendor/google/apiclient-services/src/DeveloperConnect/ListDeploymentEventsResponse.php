<?php


namespace Google\Service\DeveloperConnect;

class ListDeploymentEventsResponse extends \Google\Collection
{
  protected $collection_key = 'deploymentEvents';
  protected $deploymentEventsType = DeploymentEvent::class;
  protected $deploymentEventsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDeploymentEvents($deploymentEvents)
  {
    $this->deploymentEvents = $deploymentEvents;
  }
  
  public function getDeploymentEvents()
  {
    return $this->deploymentEvents;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListDeploymentEventsResponse::class, 'Google_Service_DeveloperConnect_ListDeploymentEventsResponse');
