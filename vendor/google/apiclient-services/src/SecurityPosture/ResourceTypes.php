<?php


namespace Google\Service\SecurityPosture;

class ResourceTypes extends \Google\Collection
{
  protected $collection_key = 'included';
  
  public $included;

  
  public function setIncluded($included)
  {
    $this->included = $included;
  }
  
  public function getIncluded()
  {
    return $this->included;
  }
}


class_alias(ResourceTypes::class, 'Google_Service_SecurityPosture_ResourceTypes');
