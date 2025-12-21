<?php


namespace Google\Service\FirebaseRules;

class ExpressionReport extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $childrenType = ExpressionReport::class;
  protected $childrenDataType = 'array';
  protected $sourcePositionType = SourcePosition::class;
  protected $sourcePositionDataType = '';
  protected $valuesType = ValueCount::class;
  protected $valuesDataType = 'array';

  
  public function setChildren($children)
  {
    $this->children = $children;
  }
  
  public function getChildren()
  {
    return $this->children;
  }
  
  public function setSourcePosition(SourcePosition $sourcePosition)
  {
    $this->sourcePosition = $sourcePosition;
  }
  
  public function getSourcePosition()
  {
    return $this->sourcePosition;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(ExpressionReport::class, 'Google_Service_FirebaseRules_ExpressionReport');
