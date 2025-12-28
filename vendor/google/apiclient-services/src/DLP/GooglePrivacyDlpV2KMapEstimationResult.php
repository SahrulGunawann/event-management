<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2KMapEstimationResult extends \Google\Collection
{
  protected $collection_key = 'kMapEstimationHistogram';
  protected $kMapEstimationHistogramType = GooglePrivacyDlpV2KMapEstimationHistogramBucket::class;
  protected $kMapEstimationHistogramDataType = 'array';

  
  public function setKMapEstimationHistogram($kMapEstimationHistogram)
  {
    $this->kMapEstimationHistogram = $kMapEstimationHistogram;
  }
  
  public function getKMapEstimationHistogram()
  {
    return $this->kMapEstimationHistogram;
  }
}


class_alias(GooglePrivacyDlpV2KMapEstimationResult::class, 'Google_Service_DLP_GooglePrivacyDlpV2KMapEstimationResult');
