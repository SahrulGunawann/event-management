<?php


namespace Google\Service\DriveActivity;

class Domain extends \Google\Model
{
  
  public $legacyId;
  
  public $name;

  
  public function setLegacyId($legacyId)
  {
    $this->legacyId = $legacyId;
  }
  
  public function getLegacyId()
  {
    return $this->legacyId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Domain::class, 'Google_Service_DriveActivity_Domain');
