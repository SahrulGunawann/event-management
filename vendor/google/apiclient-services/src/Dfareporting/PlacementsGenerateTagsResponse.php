<?php


namespace Google\Service\Dfareporting;

class PlacementsGenerateTagsResponse extends \Google\Collection
{
  protected $collection_key = 'placementTags';
  
  public $kind;
  protected $placementTagsType = PlacementTag::class;
  protected $placementTagsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPlacementTags($placementTags)
  {
    $this->placementTags = $placementTags;
  }
  
  public function getPlacementTags()
  {
    return $this->placementTags;
  }
}


class_alias(PlacementsGenerateTagsResponse::class, 'Google_Service_Dfareporting_PlacementsGenerateTagsResponse');
