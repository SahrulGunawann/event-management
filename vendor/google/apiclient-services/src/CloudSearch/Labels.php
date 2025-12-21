<?php


namespace Google\Service\CloudSearch;

class Labels extends \Google\Collection
{
  protected $collection_key = 'id';
  
  public $displayName;
  
  public $id;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(Labels::class, 'Google_Service_CloudSearch_Labels');
