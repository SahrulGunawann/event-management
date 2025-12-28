<?php


namespace Google\Service\Analytics;

class ProfileSummary extends \Google\Model
{
  
  public $id;
  
  public $kind;
  
  public $name;
  
  public $starred;
  
  public $type;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStarred($starred)
  {
    $this->starred = $starred;
  }
  
  public function getStarred()
  {
    return $this->starred;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ProfileSummary::class, 'Google_Service_Analytics_ProfileSummary');
