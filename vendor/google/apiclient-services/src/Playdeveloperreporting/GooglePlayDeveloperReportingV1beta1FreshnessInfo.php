<?php


namespace Google\Service\Playdeveloperreporting;

class GooglePlayDeveloperReportingV1beta1FreshnessInfo extends \Google\Collection
{
  protected $collection_key = 'freshnesses';
  protected $freshnessesType = GooglePlayDeveloperReportingV1beta1FreshnessInfoFreshness::class;
  protected $freshnessesDataType = 'array';

  
  public function setFreshnesses($freshnesses)
  {
    $this->freshnesses = $freshnesses;
  }
  
  public function getFreshnesses()
  {
    return $this->freshnesses;
  }
}


class_alias(GooglePlayDeveloperReportingV1beta1FreshnessInfo::class, 'Google_Service_Playdeveloperreporting_GooglePlayDeveloperReportingV1beta1FreshnessInfo');
