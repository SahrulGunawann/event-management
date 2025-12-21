<?php


namespace Google\Service\CloudSearch;

class TextKeyValue extends \Google\Model
{
  
  public $key;
  protected $onClickType = OnClick::class;
  protected $onClickDataType = '';
  
  public $text;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setOnClick(OnClick $onClick)
  {
    $this->onClick = $onClick;
  }
  
  public function getOnClick()
  {
    return $this->onClick;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(TextKeyValue::class, 'Google_Service_CloudSearch_TextKeyValue');
