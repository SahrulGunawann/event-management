<?php


namespace Google\Service\Dfareporting;

class PlacementTag extends \Google\Collection
{
  protected $collection_key = 'tagDatas';
  
  public $placementId;
  protected $tagDatasType = TagData::class;
  protected $tagDatasDataType = 'array';

  
  public function setPlacementId($placementId)
  {
    $this->placementId = $placementId;
  }
  
  public function getPlacementId()
  {
    return $this->placementId;
  }
  
  public function setTagDatas($tagDatas)
  {
    $this->tagDatas = $tagDatas;
  }
  
  public function getTagDatas()
  {
    return $this->tagDatas;
  }
}


class_alias(PlacementTag::class, 'Google_Service_Dfareporting_PlacementTag');
