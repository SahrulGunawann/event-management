<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2PubSubExpressions extends \Google\Collection
{
  
  public const LOGICAL_OPERATOR_LOGICAL_OPERATOR_UNSPECIFIED = 'LOGICAL_OPERATOR_UNSPECIFIED';
  
  public const LOGICAL_OPERATOR_OR = 'OR';
  
  public const LOGICAL_OPERATOR_AND = 'AND';
  protected $collection_key = 'conditions';
  protected $conditionsType = GooglePrivacyDlpV2PubSubCondition::class;
  protected $conditionsDataType = 'array';
  
  public $logicalOperator;

  
  public function setConditions($conditions)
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


class_alias(GooglePrivacyDlpV2PubSubExpressions::class, 'Google_Service_DLP_GooglePrivacyDlpV2PubSubExpressions');
