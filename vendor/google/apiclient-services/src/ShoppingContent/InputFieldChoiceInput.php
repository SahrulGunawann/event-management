<?php


namespace Google\Service\ShoppingContent;

class InputFieldChoiceInput extends \Google\Collection
{
  protected $collection_key = 'options';
  protected $optionsType = InputFieldChoiceInputChoiceInputOption::class;
  protected $optionsDataType = 'array';

  
  public function setOptions($options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
}


class_alias(InputFieldChoiceInput::class, 'Google_Service_ShoppingContent_InputFieldChoiceInput');
