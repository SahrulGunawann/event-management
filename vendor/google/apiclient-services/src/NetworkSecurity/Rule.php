<?php


namespace Google\Service\NetworkSecurity;

class Rule extends \Google\Collection
{
  protected $collection_key = 'sources';
  protected $destinationsType = Destination::class;
  protected $destinationsDataType = 'array';
  protected $sourcesType = Source::class;
  protected $sourcesDataType = 'array';

  
  public function setDestinations($destinations)
  {
    $this->destinations = $destinations;
  }
  
  public function getDestinations()
  {
    return $this->destinations;
  }
  
  public function setSources($sources)
  {
    $this->sources = $sources;
  }
  
  public function getSources()
  {
    return $this->sources;
  }
}


class_alias(Rule::class, 'Google_Service_NetworkSecurity_Rule');
