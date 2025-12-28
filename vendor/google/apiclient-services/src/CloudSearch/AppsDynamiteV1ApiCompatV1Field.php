<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteV1ApiCompatV1Field extends \Google\Model
{
  
  public $short;
  
  public $title;
  
  public $value;

  
  public function setShort($short)
  {
    $this->short = $short;
  }
  
  public function getShort()
  {
    return $this->short;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(AppsDynamiteV1ApiCompatV1Field::class, 'Google_Service_CloudSearch_AppsDynamiteV1ApiCompatV1Field');
