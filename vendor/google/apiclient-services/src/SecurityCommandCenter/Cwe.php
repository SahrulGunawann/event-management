<?php


namespace Google\Service\SecurityCommandCenter;

class Cwe extends \Google\Collection
{
  protected $collection_key = 'references';
  
  public $id;
  protected $referencesType = Reference::class;
  protected $referencesDataType = 'array';

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setReferences($references)
  {
    $this->references = $references;
  }
  
  public function getReferences()
  {
    return $this->references;
  }
}


class_alias(Cwe::class, 'Google_Service_SecurityCommandCenter_Cwe');
