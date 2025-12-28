<?php


namespace Google\Service\CloudSearch;

class RosterId extends \Google\Model
{
  
  public $id;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(RosterId::class, 'Google_Service_CloudSearch_RosterId');
