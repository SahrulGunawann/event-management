<?php


namespace Google\Service\ContainerAnalysis;

class Artifact extends \Google\Collection
{
  protected $collection_key = 'names';
  
  public $checksum;
  
  public $id;
  
  public $names;

  
  public function setChecksum($checksum)
  {
    $this->checksum = $checksum;
  }
  
  public function getChecksum()
  {
    return $this->checksum;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setNames($names)
  {
    $this->names = $names;
  }
  
  public function getNames()
  {
    return $this->names;
  }
}


class_alias(Artifact::class, 'Google_Service_ContainerAnalysis_Artifact');
