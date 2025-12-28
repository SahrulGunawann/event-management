<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1PersonalDetails extends \Google\Model
{
  
  public $starTime;
  
  public $starred;

  
  public function setStarTime($starTime)
  {
    $this->starTime = $starTime;
  }
  
  public function getStarTime()
  {
    return $this->starTime;
  }
  
  public function setStarred($starred)
  {
    $this->starred = $starred;
  }
  
  public function getStarred()
  {
    return $this->starred;
  }
}


class_alias(GoogleCloudDatacatalogV1PersonalDetails::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1PersonalDetails');
