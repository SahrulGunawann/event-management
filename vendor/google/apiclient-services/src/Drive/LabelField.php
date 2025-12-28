<?php


namespace Google\Service\Drive;

class LabelField extends \Google\Collection
{
  protected $collection_key = 'user';
  
  public $dateString;
  
  public $id;
  
  public $integer;
  
  public $kind;
  
  public $selection;
  
  public $text;
  protected $userType = User::class;
  protected $userDataType = 'array';
  
  public $valueType;

  
  public function setDateString($dateString)
  {
    $this->dateString = $dateString;
  }
  
  public function getDateString()
  {
    return $this->dateString;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInteger($integer)
  {
    $this->integer = $integer;
  }
  
  public function getInteger()
  {
    return $this->integer;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setSelection($selection)
  {
    $this->selection = $selection;
  }
  
  public function getSelection()
  {
    return $this->selection;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setUser($user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
  
  public function setValueType($valueType)
  {
    $this->valueType = $valueType;
  }
  
  public function getValueType()
  {
    return $this->valueType;
  }
}


class_alias(LabelField::class, 'Google_Service_Drive_LabelField');
