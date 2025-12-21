<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataAccessSpec extends \Google\Collection
{
  protected $collection_key = 'readers';
  
  public $readers;

  
  public function setReaders($readers)
  {
    $this->readers = $readers;
  }
  
  public function getReaders()
  {
    return $this->readers;
  }
}


class_alias(GoogleCloudDataplexV1DataAccessSpec::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataAccessSpec');
