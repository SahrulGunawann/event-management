<?php


namespace Google\Service\Bigquery;

class PrincipalComponentInfo extends \Google\Model
{
  
  public $cumulativeExplainedVarianceRatio;
  
  public $explainedVariance;
  
  public $explainedVarianceRatio;
  
  public $principalComponentId;

  public function setCumulativeExplainedVarianceRatio($cumulativeExplainedVarianceRatio)
  {
    $this->cumulativeExplainedVarianceRatio = $cumulativeExplainedVarianceRatio;
  }
  public function getCumulativeExplainedVarianceRatio()
  {
    return $this->cumulativeExplainedVarianceRatio;
  }
  public function setExplainedVariance($explainedVariance)
  {
    $this->explainedVariance = $explainedVariance;
  }
  public function getExplainedVariance()
  {
    return $this->explainedVariance;
  }
  public function setExplainedVarianceRatio($explainedVarianceRatio)
  {
    $this->explainedVarianceRatio = $explainedVarianceRatio;
  }
  public function getExplainedVarianceRatio()
  {
    return $this->explainedVarianceRatio;
  }
  
  public function setPrincipalComponentId($principalComponentId)
  {
    $this->principalComponentId = $principalComponentId;
  }
  
  public function getPrincipalComponentId()
  {
    return $this->principalComponentId;
  }
}


class_alias(PrincipalComponentInfo::class, 'Google_Service_Bigquery_PrincipalComponentInfo');
