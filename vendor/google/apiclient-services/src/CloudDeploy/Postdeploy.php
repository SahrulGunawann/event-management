<?php


namespace Google\Service\CloudDeploy;

class Postdeploy extends \Google\Collection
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


class_alias(Postdeploy::class, 'Google_Service_CloudDeploy_Postdeploy');
