<?php


namespace Google\Service\AndroidPublisher;

class Testers extends \Google\Collection
{
  protected $collection_key = 'googleGroups';
  
  public $googleGroups;

  
  public function setGoogleGroups($googleGroups)
  {
    $this->googleGroups = $googleGroups;
  }
  
  public function getGoogleGroups()
  {
    return $this->googleGroups;
  }
}


class_alias(Testers::class, 'Google_Service_AndroidPublisher_Testers');
