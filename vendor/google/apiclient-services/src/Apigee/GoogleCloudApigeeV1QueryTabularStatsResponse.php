<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1QueryTabularStatsResponse extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $columns;
  
  public $nextPageToken;
  
  public $values;

  
  public function setColumns($columns)
  {
    $this->columns = $columns;
  }
  
  public function getColumns()
  {
    return $this->columns;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudApigeeV1QueryTabularStatsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1QueryTabularStatsResponse');
