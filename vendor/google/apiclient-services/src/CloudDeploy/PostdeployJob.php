<?php


namespace Google\Service\CloudDeploy;

class PostdeployJob extends \Google\Collection
{
  protected $collection_key = 'actions';
  
  public $actions;

  
  public function setActions($actions)
  {
    $this->actions = $actions;
  }
  
  public function getActions()
  {
    return $this->actions;
  }
}


class_alias(PostdeployJob::class, 'Google_Service_CloudDeploy_PostdeployJob');
