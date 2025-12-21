<?php


namespace Google\Service\FirebaseAppHosting;

class TrafficSet extends \Google\Collection
{
  protected $collection_key = 'splits';
  protected $splitsType = TrafficSplit::class;
  protected $splitsDataType = 'array';

  
  public function setSplits($splits)
  {
    $this->splits = $splits;
  }
  
  public function getSplits()
  {
    return $this->splits;
  }
}


class_alias(TrafficSet::class, 'Google_Service_FirebaseAppHosting_TrafficSet');
