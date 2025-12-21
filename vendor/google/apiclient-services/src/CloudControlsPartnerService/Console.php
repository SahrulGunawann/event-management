<?php


namespace Google\Service\CloudControlsPartnerService;

class Console extends \Google\Collection
{
  protected $collection_key = 'steps';
  
  public $additionalLinks;
  
  public $consoleUris;
  
  public $steps;

  
  public function setAdditionalLinks($additionalLinks)
  {
    $this->additionalLinks = $additionalLinks;
  }
  
  public function getAdditionalLinks()
  {
    return $this->additionalLinks;
  }
  
  public function setConsoleUris($consoleUris)
  {
    $this->consoleUris = $consoleUris;
  }
  
  public function getConsoleUris()
  {
    return $this->consoleUris;
  }
  
  public function setSteps($steps)
  {
    $this->steps = $steps;
  }
  
  public function getSteps()
  {
    return $this->steps;
  }
}


class_alias(Console::class, 'Google_Service_CloudControlsPartnerService_Console');
