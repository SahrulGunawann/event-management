<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ResourceAccessSpec extends \Google\Collection
{
  protected $collection_key = 'writers';
  
  public $owners;
  
  public $readers;
  
  public $writers;

  
  public function setOwners($owners)
  {
    $this->owners = $owners;
  }
  
  public function getOwners()
  {
    return $this->owners;
  }
  
  public function setReaders($readers)
  {
    $this->readers = $readers;
  }
  
  public function getReaders()
  {
    return $this->readers;
  }
  
  public function setWriters($writers)
  {
    $this->writers = $writers;
  }
  
  public function getWriters()
  {
    return $this->writers;
  }
}


class_alias(GoogleCloudDataplexV1ResourceAccessSpec::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ResourceAccessSpec');
