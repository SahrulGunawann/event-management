<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DeidentifyDataSourceDetails extends \Google\Model
{
  protected $deidentifyStatsType = GooglePrivacyDlpV2DeidentifyDataSourceStats::class;
  protected $deidentifyStatsDataType = '';
  protected $requestedOptionsType = GooglePrivacyDlpV2RequestedDeidentifyOptions::class;
  protected $requestedOptionsDataType = '';

  
  public function setDeidentifyStats(GooglePrivacyDlpV2DeidentifyDataSourceStats $deidentifyStats)
  {
    $this->deidentifyStats = $deidentifyStats;
  }
  
  public function getDeidentifyStats()
  {
    return $this->deidentifyStats;
  }
  
  public function setRequestedOptions(GooglePrivacyDlpV2RequestedDeidentifyOptions $requestedOptions)
  {
    $this->requestedOptions = $requestedOptions;
  }
  
  public function getRequestedOptions()
  {
    return $this->requestedOptions;
  }
}


class_alias(GooglePrivacyDlpV2DeidentifyDataSourceDetails::class, 'Google_Service_DLP_GooglePrivacyDlpV2DeidentifyDataSourceDetails');
