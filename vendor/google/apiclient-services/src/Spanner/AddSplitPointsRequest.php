<?php


namespace Google\Service\Spanner;

class AddSplitPointsRequest extends \Google\Collection
{
  protected $collection_key = 'splitPoints';
  
  public $initiator;
  protected $splitPointsType = SplitPoints::class;
  protected $splitPointsDataType = 'array';

  
  public function setInitiator($initiator)
  {
    $this->initiator = $initiator;
  }
  
  public function getInitiator()
  {
    return $this->initiator;
  }
  
  public function setSplitPoints($splitPoints)
  {
    $this->splitPoints = $splitPoints;
  }
  
  public function getSplitPoints()
  {
    return $this->splitPoints;
  }
}


class_alias(AddSplitPointsRequest::class, 'Google_Service_Spanner_AddSplitPointsRequest');
