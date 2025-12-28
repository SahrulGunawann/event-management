<?php


namespace Google\Service\CloudSearch;

class References extends \Google\Collection
{
  protected $collection_key = 'references';
  protected $referencesType = Reference::class;
  protected $referencesDataType = 'array';

  
  public function setReferences($references)
  {
    $this->references = $references;
  }
  
  public function getReferences()
  {
    return $this->references;
  }
}


class_alias(References::class, 'Google_Service_CloudSearch_References');
