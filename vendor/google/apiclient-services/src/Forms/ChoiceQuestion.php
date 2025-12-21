<?php


namespace Google\Service\Forms;

class ChoiceQuestion extends \Google\Collection
{
  
  public const TYPE_CHOICE_TYPE_UNSPECIFIED = 'CHOICE_TYPE_UNSPECIFIED';
  
  public const TYPE_RADIO = 'RADIO';
  
  public const TYPE_CHECKBOX = 'CHECKBOX';
  
  public const TYPE_DROP_DOWN = 'DROP_DOWN';
  protected $collection_key = 'options';
  protected $optionsType = Option::class;
  protected $optionsDataType = 'array';
  
  public $shuffle;
  
  public $type;

  
  public function setOptions($options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
  
  public function setShuffle($shuffle)
  {
    $this->shuffle = $shuffle;
  }
  
  public function getShuffle()
  {
    return $this->shuffle;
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


class_alias(ChoiceQuestion::class, 'Google_Service_Forms_ChoiceQuestion');
