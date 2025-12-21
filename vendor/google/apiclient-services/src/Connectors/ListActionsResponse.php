<?php


namespace Google\Service\Connectors;

class ListActionsResponse extends \Google\Collection
{
  protected $collection_key = 'unsupportedActionNames';
  protected $actionsType = Action::class;
  protected $actionsDataType = 'array';
  
  public $metadata;
  
  public $nextPageToken;
  
  public $unsupportedActionNames;

  
  public function setActions($actions)
  {
    $this->actions = $actions;
  }
  
  public function getActions()
  {
    return $this->actions;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnsupportedActionNames($unsupportedActionNames)
  {
    $this->unsupportedActionNames = $unsupportedActionNames;
  }
  
  public function getUnsupportedActionNames()
  {
    return $this->unsupportedActionNames;
  }
}


class_alias(ListActionsResponse::class, 'Google_Service_Connectors_ListActionsResponse');
