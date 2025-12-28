<?php


namespace Google\Service\CloudAsset;

class GoogleIdentityAccesscontextmanagerV1AccessLevel extends \Google\Model
{
  protected $basicType = GoogleIdentityAccesscontextmanagerV1BasicLevel::class;
  protected $basicDataType = '';
  protected $customType = GoogleIdentityAccesscontextmanagerV1CustomLevel::class;
  protected $customDataType = '';
  
  public $description;
  
  public $name;
  
  public $title;

  
  public function setBasic(GoogleIdentityAccesscontextmanagerV1BasicLevel $basic)
  {
    $this->basic = $basic;
  }
  
  public function getBasic()
  {
    return $this->basic;
  }
  
  public function setCustom(GoogleIdentityAccesscontextmanagerV1CustomLevel $custom)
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


class_alias(GoogleIdentityAccesscontextmanagerV1AccessLevel::class, 'Google_Service_CloudAsset_GoogleIdentityAccesscontextmanagerV1AccessLevel');
