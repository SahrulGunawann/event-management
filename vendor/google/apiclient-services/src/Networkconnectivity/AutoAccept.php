<?php


namespace Google\Service\Networkconnectivity;

class AutoAccept extends \Google\Collection
{
  protected $collection_key = 'autoAcceptProjects';
  
  public $autoAcceptProjects;

  
  public function setAutoAcceptProjects($autoAcceptProjects)
  {
    $this->autoAcceptProjects = $autoAcceptProjects;
  }
  
  public function getAutoAcceptProjects()
  {
    return $this->autoAcceptProjects;
  }
}


class_alias(AutoAccept::class, 'Google_Service_Networkconnectivity_AutoAccept');
