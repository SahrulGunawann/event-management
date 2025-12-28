<?php


namespace Google\Service\Datastore;

class GqlQueryParameter extends \Google\Model
{
  
  public $cursor;
  protected $valueType = Value::class;
  protected $valueDataType = '';

  
  public function setCursor($cursor)
  {
    $this->cursor = $cursor;
  }
  
  public function getCursor()
  {
    return $this->cursor;
  }
  
  public function setValue(Value $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GqlQueryParameter::class, 'Google_Service_Datastore_GqlQueryParameter');
