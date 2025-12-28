<?php


namespace Google\Service\Spanner;

class DerivedMetric extends \Google\Model
{
  protected $denominatorType = LocalizedString::class;
  protected $denominatorDataType = '';
  protected $numeratorType = LocalizedString::class;
  protected $numeratorDataType = '';

  
  public function setDenominator(LocalizedString $denominator)
  {
    $this->denominator = $denominator;
  }
  
  public function getDenominator()
  {
    return $this->denominator;
  }
  
  public function setNumerator(LocalizedString $numerator)
  {
    $this->numerator = $numerator;
  }
  
  public function getNumerator()
  {
    return $this->numerator;
  }
}


class_alias(DerivedMetric::class, 'Google_Service_Spanner_DerivedMetric');
