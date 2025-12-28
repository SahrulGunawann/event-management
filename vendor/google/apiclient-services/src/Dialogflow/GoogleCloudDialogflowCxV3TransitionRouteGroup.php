<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3TransitionRouteGroup extends \Google\Collection
{
  protected $collection_key = 'transitionRoutes';
  
  public $displayName;
  
  public $name;
  protected $transitionRoutesType = GoogleCloudDialogflowCxV3TransitionRoute::class;
  protected $transitionRoutesDataType = 'array';

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTransitionRoutes($transitionRoutes)
  {
    $this->transitionRoutes = $transitionRoutes;
  }
  
  public function getTransitionRoutes()
  {
    return $this->transitionRoutes;
  }
}


class_alias(GoogleCloudDialogflowCxV3TransitionRouteGroup::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3TransitionRouteGroup');
