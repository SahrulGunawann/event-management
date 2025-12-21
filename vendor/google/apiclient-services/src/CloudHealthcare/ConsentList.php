<?php


namespace Google\Service\CloudHealthcare;

class ConsentList extends \Google\Collection
{
  protected $collection_key = 'consents';
  
  public $consents;

  
  public function setConsents($consents)
  {
    $this->consents = $consents;
  }
  
  public function getConsents()
  {
    return $this->consents;
  }
}


class_alias(ConsentList::class, 'Google_Service_CloudHealthcare_ConsentList');
