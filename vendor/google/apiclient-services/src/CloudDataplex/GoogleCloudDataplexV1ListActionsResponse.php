<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListActionsResponse extends \Google\Collection
{
  protected $collection_key = 'actions';
  protected $actionsType = GoogleCloudDataplexV1Action::class;
  protected $actionsDataType = 'array';
  
  public $nextPageToken;

  
  public function setActions($actions)
  {
    $this->actions = $actions;
  }
  
  public function getActions()
  {
    return $this->actions;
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


class_alias(GoogleCloudDataplexV1ListActionsResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListActionsResponse');
