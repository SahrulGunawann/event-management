<?php


namespace Google\Service\Dfareporting;

class ListTargetingExpression extends \Google\Model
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


class_alias(ListTargetingExpression::class, 'Google_Service_Dfareporting_ListTargetingExpression');
