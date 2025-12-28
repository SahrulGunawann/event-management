<?php


namespace Google\Service\Transcoder;

class TextAtom extends \Google\Collection
{
  protected $collection_key = 'inputs';
  protected $inputsType = TextInput::class;
  protected $inputsDataType = 'array';
  
  public $key;

  
  public function setInputs($inputs)
  {
    $this->inputs = $inputs;
  }
  
  public function getInputs()
  {
    return $this->inputs;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
}


class_alias(TextAtom::class, 'Google_Service_Transcoder_TextAtom');
