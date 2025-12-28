<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Expressions extends \Google\Model
{
  
  public const LOGICAL_OPERATOR_LOGICAL_OPERATOR_UNSPECIFIED = 'LOGICAL_OPERATOR_UNSPECIFIED';
  
  public const LOGICAL_OPERATOR_AND = 'AND';
  protected $conditionsType = GooglePrivacyDlpV2Conditions::class;
  protected $conditionsDataType = '';
  
  public $logicalOperator;

  
  public function setConditions(GooglePrivacyDlpV2Conditions $conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setLogicalOperator($logicalOperator)
  {
    $this->logicalOperator = $logicalOperator;
  }
  
  public function getLogicalOperator()
  {
    return $this->logicalOperator;
  }
}


class_alias(GooglePrivacyDlpV2Expressions::class, 'Google_Service_DLP_GooglePrivacyDlpV2Expressions');
