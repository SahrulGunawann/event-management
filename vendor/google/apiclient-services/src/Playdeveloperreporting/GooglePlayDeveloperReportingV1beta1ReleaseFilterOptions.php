<?php


namespace Google\Service\Playdeveloperreporting;

class GooglePlayDeveloperReportingV1beta1ReleaseFilterOptions extends \Google\Collection
{
  protected $collection_key = 'tracks';
  protected $tracksType = GooglePlayDeveloperReportingV1beta1Track::class;
  protected $tracksDataType = 'array';

  
  public function setTracks($tracks)
  {
    $this->tracks = $tracks;
  }
  
  public function getTracks()
  {
    return $this->tracks;
  }
}


class_alias(GooglePlayDeveloperReportingV1beta1ReleaseFilterOptions::class, 'Google_Service_Playdeveloperreporting_GooglePlayDeveloperReportingV1beta1ReleaseFilterOptions');
