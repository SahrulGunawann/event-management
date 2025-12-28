<?php


namespace Google\Service\ShoppingContent;

class InputValueChoiceInputValue extends \Google\Model
{
  
  public $choiceInputOptionId;

  
  public function setChoiceInputOptionId($choiceInputOptionId)
  {
    $this->choiceInputOptionId = $choiceInputOptionId;
  }
  
  public function getChoiceInputOptionId()
  {
    return $this->choiceInputOptionId;
  }
}


class_alias(InputValueChoiceInputValue::class, 'Google_Service_ShoppingContent_InputValueChoiceInputValue');
