<?php


namespace Google\Service\Dataproc;

class SearchSparkApplicationStagesResponse extends \Google\Collection
{
  protected $collection_key = 'sparkApplicationStages';
  
  public $nextPageToken;
  protected $sparkApplicationStagesType = StageData::class;
  protected $sparkApplicationStagesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSparkApplicationStages($sparkApplicationStages)
  {
    $this->sparkApplicationStages = $sparkApplicationStages;
  }
  
  public function getSparkApplicationStages()
  {
    return $this->sparkApplicationStages;
  }
}


class_alias(SearchSparkApplicationStagesResponse::class, 'Google_Service_Dataproc_SearchSparkApplicationStagesResponse');
