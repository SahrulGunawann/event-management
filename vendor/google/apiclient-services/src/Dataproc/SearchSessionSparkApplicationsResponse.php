<?php


namespace Google\Service\Dataproc;

class SearchSessionSparkApplicationsResponse extends \Google\Collection
{
  protected $collection_key = 'sparkApplications';
  
  public $nextPageToken;
  protected $sparkApplicationsType = SparkApplication::class;
  protected $sparkApplicationsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSparkApplications($sparkApplications)
  {
    $this->sparkApplications = $sparkApplications;
  }
  
  public function getSparkApplications()
  {
    return $this->sparkApplications;
  }
}


class_alias(SearchSessionSparkApplicationsResponse::class, 'Google_Service_Dataproc_SearchSessionSparkApplicationsResponse');
