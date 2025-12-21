<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1ScoreMetrics extends \Google\Model
{
  protected $actionMetricsType = GoogleCloudRecaptchaenterpriseV1ScoreDistribution::class;
  protected $actionMetricsDataType = 'map';
  protected $overallMetricsType = GoogleCloudRecaptchaenterpriseV1ScoreDistribution::class;
  protected $overallMetricsDataType = '';

  
  public function setActionMetrics($actionMetrics)
  {
    $this->actionMetrics = $actionMetrics;
  }
  
  public function getActionMetrics()
  {
    return $this->actionMetrics;
  }
  
  public function setOverallMetrics(GoogleCloudRecaptchaenterpriseV1ScoreDistribution $overallMetrics)
  {
    $this->overallMetrics = $overallMetrics;
  }
  
  public function getOverallMetrics()
  {
    return $this->overallMetrics;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1ScoreMetrics::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1ScoreMetrics');
