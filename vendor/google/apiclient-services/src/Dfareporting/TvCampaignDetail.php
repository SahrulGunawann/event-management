<?php


namespace Google\Service\Dfareporting;

class TvCampaignDetail extends \Google\Collection
{
  protected $collection_key = 'timepoints';
  
  public $id;
  
  public $kind;
  protected $timepointsType = TvCampaignTimepoint::class;
  protected $timepointsDataType = 'array';

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setTimepoints($timepoints)
  {
    $this->timepoints = $timepoints;
  }
  
  public function getTimepoints()
  {
    return $this->timepoints;
  }
}


class_alias(TvCampaignDetail::class, 'Google_Service_Dfareporting_TvCampaignDetail');
