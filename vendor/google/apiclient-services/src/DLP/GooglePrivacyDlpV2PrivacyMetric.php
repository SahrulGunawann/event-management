<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2PrivacyMetric extends \Google\Model
{
  protected $categoricalStatsConfigType = GooglePrivacyDlpV2CategoricalStatsConfig::class;
  protected $categoricalStatsConfigDataType = '';
  protected $deltaPresenceEstimationConfigType = GooglePrivacyDlpV2DeltaPresenceEstimationConfig::class;
  protected $deltaPresenceEstimationConfigDataType = '';
  protected $kAnonymityConfigType = GooglePrivacyDlpV2KAnonymityConfig::class;
  protected $kAnonymityConfigDataType = '';
  protected $kMapEstimationConfigType = GooglePrivacyDlpV2KMapEstimationConfig::class;
  protected $kMapEstimationConfigDataType = '';
  protected $lDiversityConfigType = GooglePrivacyDlpV2LDiversityConfig::class;
  protected $lDiversityConfigDataType = '';
  protected $numericalStatsConfigType = GooglePrivacyDlpV2NumericalStatsConfig::class;
  protected $numericalStatsConfigDataType = '';

  
  public function setCategoricalStatsConfig(GooglePrivacyDlpV2CategoricalStatsConfig $categoricalStatsConfig)
  {
    $this->categoricalStatsConfig = $categoricalStatsConfig;
  }
  
  public function getCategoricalStatsConfig()
  {
    return $this->categoricalStatsConfig;
  }
  
  public function setDeltaPresenceEstimationConfig(GooglePrivacyDlpV2DeltaPresenceEstimationConfig $deltaPresenceEstimationConfig)
  {
    $this->deltaPresenceEstimationConfig = $deltaPresenceEstimationConfig;
  }
  
  public function getDeltaPresenceEstimationConfig()
  {
    return $this->deltaPresenceEstimationConfig;
  }
  
  public function setKAnonymityConfig(GooglePrivacyDlpV2KAnonymityConfig $kAnonymityConfig)
  {
    $this->kAnonymityConfig = $kAnonymityConfig;
  }
  
  public function getKAnonymityConfig()
  {
    return $this->kAnonymityConfig;
  }
  
  public function setKMapEstimationConfig(GooglePrivacyDlpV2KMapEstimationConfig $kMapEstimationConfig)
  {
    $this->kMapEstimationConfig = $kMapEstimationConfig;
  }
  
  public function getKMapEstimationConfig()
  {
    return $this->kMapEstimationConfig;
  }
  
  public function setLDiversityConfig(GooglePrivacyDlpV2LDiversityConfig $lDiversityConfig)
  {
    $this->lDiversityConfig = $lDiversityConfig;
  }
  
  public function getLDiversityConfig()
  {
    return $this->lDiversityConfig;
  }
  
  public function setNumericalStatsConfig(GooglePrivacyDlpV2NumericalStatsConfig $numericalStatsConfig)
  {
    $this->numericalStatsConfig = $numericalStatsConfig;
  }
  
  public function getNumericalStatsConfig()
  {
    return $this->numericalStatsConfig;
  }
}


class_alias(GooglePrivacyDlpV2PrivacyMetric::class, 'Google_Service_DLP_GooglePrivacyDlpV2PrivacyMetric');
