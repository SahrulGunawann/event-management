<?php


namespace Google\Service\Classroom;

class MultipleChoiceQuestion extends \Google\Collection
{
  protected $collection_key = 'choices';
  
  public $choices;

  
  public function setChoices($choices)
  {
    $this->choices = $choices;
  }
  
  public function getChoices()
  {
    return $this->choices;
  }
}


class_alias(MultipleChoiceQuestion::class, 'Google_Service_Classroom_MultipleChoiceQuestion');
