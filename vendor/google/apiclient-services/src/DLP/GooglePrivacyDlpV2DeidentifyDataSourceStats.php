<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DeidentifyDataSourceStats extends \Google\Model
{
  
  public $transformationCount;
  
  public $transformationErrorCount;
  
  public $transformedBytes;

  
  public function setTransformationCount($transformationCount)
  {
    $this->transformationCount = $transformationCount;
  }
  
  public function getTransformationCount()
  {
    return $this->transformationCount;
  }
  
  public function setTransformationErrorCount($transformationErrorCount)
  {
    $this->transformationErrorCount = $transformationErrorCount;
  }
  
  public function getTransformationErrorCount()
  {
    return $this->transformationErrorCount;
  }
  
  public function setTransformedBytes($transformedBytes)
  {
    $this->transformedBytes = $transformedBytes;
  }
  
  public function getTransformedBytes()
  {
    return $this->transformedBytes;
  }
}


class_alias(GooglePrivacyDlpV2DeidentifyDataSourceStats::class, 'Google_Service_DLP_GooglePrivacyDlpV2DeidentifyDataSourceStats');
