<?php


namespace Google\Service\CloudControlsPartnerService;

class Gcloud extends \Google\Collection
{
  protected $collection_key = 'steps';
  
  public $additionalLinks;
  
  public $gcloudCommands;
  
  public $steps;

  
  public function setAdditionalLinks($additionalLinks)
  {
    $this->additionalLinks = $additionalLinks;
  }
  
  public function getAdditionalLinks()
  {
    return $this->additionalLinks;
  }
  
  public function setGcloudCommands($gcloudCommands)
  {
    $this->gcloudCommands = $gcloudCommands;
  }
  
  public function getGcloudCommands()
  {
    return $this->gcloudCommands;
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


class_alias(Gcloud::class, 'Google_Service_CloudControlsPartnerService_Gcloud');
