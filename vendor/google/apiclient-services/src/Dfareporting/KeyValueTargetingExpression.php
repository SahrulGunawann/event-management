<?php


namespace Google\Service\Dfareporting;

class KeyValueTargetingExpression extends \Google\Model
{
  
  public $expression;

  
  public function setExpression($expression)
  {
    $this->expression = $expression;
  }
  
  public function getExpression()
  {
    return $this->expression;
  }
}


class_alias(KeyValueTargetingExpression::class, 'Google_Service_Dfareporting_KeyValueTargetingExpression');
