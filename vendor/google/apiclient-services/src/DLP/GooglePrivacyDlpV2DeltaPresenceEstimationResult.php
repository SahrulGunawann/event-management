<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DeltaPresenceEstimationResult extends \Google\Collection
{
  protected $collection_key = 'deltaPresenceEstimationHistogram';
  protected $deltaPresenceEstimationHistogramType = GooglePrivacyDlpV2DeltaPresenceEstimationHistogramBucket::class;
  protected $deltaPresenceEstimationHistogramDataType = 'array';

  
  public function setDeltaPresenceEstimationHistogram($deltaPresenceEstimationHistogram)
  {
    $this->deltaPresenceEstimationHistogram = $deltaPresenceEstimationHistogram;
  }
  
  public function getDeltaPresenceEstimationHistogram()
  {
    return $this->deltaPresenceEstimationHistogram;
  }
}


class_alias(GooglePrivacyDlpV2DeltaPresenceEstimationResult::class, 'Google_Service_DLP_GooglePrivacyDlpV2DeltaPresenceEstimationResult');
