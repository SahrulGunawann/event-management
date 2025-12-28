<?php


namespace Google\Service\CloudAsset;

class GoogleCloudAssetV1Rule extends \Google\Model
{
  
  public $allowAll;
  protected $conditionType = Expr::class;
  protected $conditionDataType = '';
  protected $conditionEvaluationType = ConditionEvaluation::class;
  protected $conditionEvaluationDataType = '';
  
  public $denyAll;
  
  public $enforce;
  protected $valuesType = GoogleCloudAssetV1StringValues::class;
  protected $valuesDataType = '';

  
  public function setAllowAll($allowAll)
  {
    $this->allowAll = $allowAll;
  }
  
  public function getAllowAll()
  {
    return $this->allowAll;
  }
  
  public function setCondition(Expr $condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setConditionEvaluation(ConditionEvaluation $conditionEvaluation)
  {
    $this->conditionEvaluation = $conditionEvaluation;
  }
  
  public function getConditionEvaluation()
  {
    return $this->conditionEvaluation;
  }
  
  public function setDenyAll($denyAll)
  {
    $this->denyAll = $denyAll;
  }
  
  public function getDenyAll()
  {
    return $this->denyAll;
  }
  
  public function setEnforce($enforce)
  {
    $this->enforce = $enforce;
  }
  
  public function getEnforce()
  {
    return $this->enforce;
  }
  
  public function setValues(GoogleCloudAssetV1StringValues $values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudAssetV1Rule::class, 'Google_Service_CloudAsset_GoogleCloudAssetV1Rule');
