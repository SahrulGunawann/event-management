<?php


namespace Google\Service\Playdeveloperreporting;

class GooglePlayDeveloperReportingV1beta1ExcessiveWakeupRateMetricSet extends \Google\Model
{
  protected $freshnessInfoType = GooglePlayDeveloperReportingV1beta1FreshnessInfo::class;
  protected $freshnessInfoDataType = '';
  
  public $name;

  
  public function setFreshnessInfo(GooglePlayDeveloperReportingV1beta1FreshnessInfo $freshnessInfo)
  {
    $this->freshnessInfo = $freshnessInfo;
  }
  
  public function getFreshnessInfo()
  {
    return $this->freshnessInfo;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GooglePlayDeveloperReportingV1beta1ExcessiveWakeupRateMetricSet::class, 'Google_Service_Playdeveloperreporting_GooglePlayDeveloperReportingV1beta1ExcessiveWakeupRateMetricSet');
