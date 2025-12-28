<?php


namespace Google\Service\YouTube;

class AbuseType extends \Google\Model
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


class_alias(AbuseType::class, 'Google_Service_YouTube_AbuseType');
