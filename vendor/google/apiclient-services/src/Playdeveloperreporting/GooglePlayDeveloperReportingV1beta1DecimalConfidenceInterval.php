<?php


namespace Google\Service\Playdeveloperreporting;

class GooglePlayDeveloperReportingV1beta1DecimalConfidenceInterval extends \Google\Model
{
  protected $lowerBoundType = GoogleTypeDecimal::class;
  protected $lowerBoundDataType = '';
  protected $upperBoundType = GoogleTypeDecimal::class;
  protected $upperBoundDataType = '';

  
  public function setLowerBound(GoogleTypeDecimal $lowerBound)
  {
    $this->lowerBound = $lowerBound;
  }
  
  public function getLowerBound()
  {
    return $this->lowerBound;
  }
  
  public function setUpperBound(GoogleTypeDecimal $upperBound)
  {
    $this->upperBound = $upperBound;
  }
  
  public function getUpperBound()
  {
    return $this->upperBound;
  }
}


class_alias(GooglePlayDeveloperReportingV1beta1DecimalConfidenceInterval::class, 'Google_Service_Playdeveloperreporting_GooglePlayDeveloperReportingV1beta1DecimalConfidenceInterval');
