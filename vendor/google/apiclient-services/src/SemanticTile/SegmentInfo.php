<?php


namespace Google\Service\SemanticTile;

class SegmentInfo extends \Google\Model
{
  protected $roadInfoType = RoadInfo::class;
  protected $roadInfoDataType = '';

  
  public function setRoadInfo(RoadInfo $roadInfo)
  {
    $this->roadInfo = $roadInfo;
  }
  
  public function getRoadInfo()
  {
    return $this->roadInfo;
  }
}


class_alias(SegmentInfo::class, 'Google_Service_SemanticTile_SegmentInfo');
