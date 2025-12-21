<?php


namespace Google\Service\BigQueryDataPolicyService;

class DataMaskingPolicy extends \Google\Model
{
  
  public const PREDEFINED_EXPRESSION_PREDEFINED_EXPRESSION_UNSPECIFIED = 'PREDEFINED_EXPRESSION_UNSPECIFIED';
  
  public const PREDEFINED_EXPRESSION_SHA256 = 'SHA256';
  
  public const PREDEFINED_EXPRESSION_ALWAYS_NULL = 'ALWAYS_NULL';
  
  public const PREDEFINED_EXPRESSION_DEFAULT_MASKING_VALUE = 'DEFAULT_MASKING_VALUE';
  
  public const PREDEFINED_EXPRESSION_LAST_FOUR_CHARACTERS = 'LAST_FOUR_CHARACTERS';
  
  public const PREDEFINED_EXPRESSION_FIRST_FOUR_CHARACTERS = 'FIRST_FOUR_CHARACTERS';
  
  public const PREDEFINED_EXPRESSION_EMAIL_MASK = 'EMAIL_MASK';
  
  public const PREDEFINED_EXPRESSION_DATE_YEAR_MASK = 'DATE_YEAR_MASK';
  
  public const PREDEFINED_EXPRESSION_RANDOM_HASH = 'RANDOM_HASH';
  
  public $predefinedExpression;
  
  public $routine;

  
  public function setPredefinedExpression($predefinedExpression)
  {
    $this->predefinedExpression = $predefinedExpression;
  }
  
  public function getPredefinedExpression()
  {
    return $this->predefinedExpression;
  }
  
  public function setRoutine($routine)
  {
    $this->routine = $routine;
  }
  
  public function getRoutine()
  {
    return $this->routine;
  }
}


class_alias(DataMaskingPolicy::class, 'Google_Service_BigQueryDataPolicyService_DataMaskingPolicy');
