<?php


namespace Google\Service\Playdeveloperreporting;

class GooglePlayDeveloperReportingV1beta1Track extends \Google\Collection
{
  protected $collection_key = 'servingReleases';
  
  public $displayName;
  protected $servingReleasesType = GooglePlayDeveloperReportingV1beta1Release::class;
  protected $servingReleasesDataType = 'array';
  
  public $type;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setServingReleases($servingReleases)
  {
    $this->servingReleases = $servingReleases;
  }
  
  public function getServingReleases()
  {
    return $this->servingReleases;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GooglePlayDeveloperReportingV1beta1Track::class, 'Google_Service_Playdeveloperreporting_GooglePlayDeveloperReportingV1beta1Track');
