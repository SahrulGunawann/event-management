<?php


namespace Google\Service\AccessContextManager;

class AccessLevel extends \Google\Model
{
  protected $basicType = BasicLevel::class;
  protected $basicDataType = '';
  protected $customType = CustomLevel::class;
  protected $customDataType = '';
  
  public $description;
  
  public $name;
  
  public $title;

  
  public function setBasic(BasicLevel $basic)
  {
    $this->basic = $basic;
  }
  
  public function getBasic()
  {
    return $this->basic;
  }
  
  public function setCustom(CustomLevel $custom)
  {
    $this->custom = $custom;
  }
  
  public function getCustom()
  {
    return $this->custom;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(AccessLevel::class, 'Google_Service_AccessContextManager_AccessLevel');
