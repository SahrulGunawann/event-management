<?php


namespace Google\Service\DataPortability;

class CheckAccessTypeResponse extends \Google\Collection
{
  protected $collection_key = 'timeBasedResources';
  
  public $oneTimeResources;
  
  public $timeBasedResources;

  
  public function setOneTimeResources($oneTimeResources)
  {
    $this->oneTimeResources = $oneTimeResources;
  }
  
  public function getOneTimeResources()
  {
    return $this->oneTimeResources;
  }
  
  public function setTimeBasedResources($timeBasedResources)
  {
    $this->timeBasedResources = $timeBasedResources;
  }
  
  public function getTimeBasedResources()
  {
    return $this->timeBasedResources;
  }
}


class_alias(CheckAccessTypeResponse::class, 'Google_Service_DataPortability_CheckAccessTypeResponse');
