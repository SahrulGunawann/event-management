<?php


namespace Google\Service\FirebaseRules;

class VisitedExpression extends \Google\Model
{
  protected $sourcePositionType = SourcePosition::class;
  protected $sourcePositionDataType = '';
  
  public $value;

  
  public function setSourcePosition(SourcePosition $sourcePosition)
  {
    $this->sourcePosition = $sourcePosition;
  }
  
  public function getSourcePosition()
  {
    return $this->sourcePosition;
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


class_alias(VisitedExpression::class, 'Google_Service_FirebaseRules_VisitedExpression');
