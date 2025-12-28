<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2TransformationOverview extends \Google\Collection
{
  protected $collection_key = 'transformationSummaries';
  protected $transformationSummariesType = GooglePrivacyDlpV2TransformationSummary::class;
  protected $transformationSummariesDataType = 'array';
  
  public $transformedBytes;

  
  public function setTransformationSummaries($transformationSummaries)
  {
    $this->transformationSummaries = $transformationSummaries;
  }
  
  public function getTransformationSummaries()
  {
    return $this->transformationSummaries;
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


class_alias(GooglePrivacyDlpV2TransformationOverview::class, 'Google_Service_DLP_GooglePrivacyDlpV2TransformationOverview');
