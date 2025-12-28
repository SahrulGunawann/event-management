<?php


namespace Google\Service\Advisorynotifications;

class GoogleCloudAdvisorynotificationsV1Attachment extends \Google\Model
{
  protected $csvType = GoogleCloudAdvisorynotificationsV1Csv::class;
  protected $csvDataType = '';
  
  public $displayName;

  
  public function setCsv(GoogleCloudAdvisorynotificationsV1Csv $csv)
  {
    $this->csv = $csv;
  }
  
  public function getCsv()
  {
    return $this->csv;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
}


class_alias(GoogleCloudAdvisorynotificationsV1Attachment::class, 'Google_Service_Advisorynotifications_GoogleCloudAdvisorynotificationsV1Attachment');
