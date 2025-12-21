<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteV1ApiCompatV1Action extends \Google\Model
{
  protected $confirmType = AppsDynamiteV1ApiCompatV1ActionConfirm::class;
  protected $confirmDataType = '';
  
  public $name;
  
  public $style;
  
  public $text;
  
  public $type;
  
  public $value;

  
  public function setConfirm(AppsDynamiteV1ApiCompatV1ActionConfirm $confirm)
  {
    $this->confirm = $confirm;
  }
  
  public function getConfirm()
  {
    return $this->confirm;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStyle($style)
  {
    $this->style = $style;
  }
  
  public function getStyle()
  {
    return $this->style;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(AppsDynamiteV1ApiCompatV1Action::class, 'Google_Service_CloudSearch_AppsDynamiteV1ApiCompatV1Action');
