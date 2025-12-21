<?php


namespace Google\Service\CloudHealthcare;

class SchemaGroup extends \Google\Collection
{
  protected $collection_key = 'members';
  
  public $choice;
  
  public $maxOccurs;
  protected $membersType = GroupOrSegment::class;
  protected $membersDataType = 'array';
  
  public $minOccurs;
  
  public $name;

  
  public function setChoice($choice)
  {
    $this->choice = $choice;
  }
  
  public function getChoice()
  {
    return $this->choice;
  }
  
  public function setMaxOccurs($maxOccurs)
  {
    $this->maxOccurs = $maxOccurs;
  }
  
  public function getMaxOccurs()
  {
    return $this->maxOccurs;
  }
  
  public function setMembers($members)
  {
    $this->members = $members;
  }
  
  public function getMembers()
  {
    return $this->members;
  }
  
  public function setMinOccurs($minOccurs)
  {
    $this->minOccurs = $minOccurs;
  }
  
  public function getMinOccurs()
  {
    return $this->minOccurs;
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


class_alias(SchemaGroup::class, 'Google_Service_CloudHealthcare_SchemaGroup');
