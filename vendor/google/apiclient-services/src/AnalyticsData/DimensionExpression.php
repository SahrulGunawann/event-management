<?php


namespace Google\Service\AnalyticsData;

class DimensionExpression extends \Google\Model
{
  protected $concatenateType = ConcatenateExpression::class;
  protected $concatenateDataType = '';
  protected $lowerCaseType = CaseExpression::class;
  protected $lowerCaseDataType = '';
  protected $upperCaseType = CaseExpression::class;
  protected $upperCaseDataType = '';

  
  public function setConcatenate(ConcatenateExpression $concatenate)
  {
    $this->concatenate = $concatenate;
  }
  
  public function getConcatenate()
  {
    return $this->concatenate;
  }
  
  public function setLowerCase(CaseExpression $lowerCase)
  {
    $this->lowerCase = $lowerCase;
  }
  
  public function getLowerCase()
  {
    return $this->lowerCase;
  }
  
  public function setUpperCase(CaseExpression $upperCase)
  {
    $this->upperCase = $upperCase;
  }
  
  public function getUpperCase()
  {
    return $this->upperCase;
  }
}


class_alias(DimensionExpression::class, 'Google_Service_AnalyticsData_DimensionExpression');
