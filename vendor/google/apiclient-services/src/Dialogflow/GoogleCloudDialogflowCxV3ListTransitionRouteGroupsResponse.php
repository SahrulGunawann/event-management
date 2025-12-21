<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ListTransitionRouteGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'transitionRouteGroups';
  
  public $nextPageToken;
  protected $transitionRouteGroupsType = GoogleCloudDialogflowCxV3TransitionRouteGroup::class;
  protected $transitionRouteGroupsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTransitionRouteGroups($transitionRouteGroups)
  {
    $this->transitionRouteGroups = $transitionRouteGroups;
  }
  
  public function getTransitionRouteGroups()
  {
    return $this->transitionRouteGroups;
  }
}


class_alias(GoogleCloudDialogflowCxV3ListTransitionRouteGroupsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ListTransitionRouteGroupsResponse');
