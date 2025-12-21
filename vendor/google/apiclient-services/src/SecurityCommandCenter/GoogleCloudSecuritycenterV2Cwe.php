<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Cwe extends \Google\Collection
{
  protected $collection_key = 'references';
  
  public $id;
  protected $referencesType = GoogleCloudSecuritycenterV2Reference::class;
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


class_alias(GoogleCloudSecuritycenterV2Cwe::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Cwe');
